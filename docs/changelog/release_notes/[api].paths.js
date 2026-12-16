import { loadEnv } from 'vitepress';

export default {
    async items() {
        const notes = await this.paths();

        const items = new Map;
        notes.forEach(({ params: item }) => {
            if (!items.has(item.category)) {
                let title = item.category;
                if (item.category === 'buy') {
                    title = 'Buying APIs'
                } else if (item.category === 'developer') {
                    title = 'Developer APIs'
                } else if (item.category === 'sell') {
                    title = 'Selling APIs'
                }
                items.set(item.category, {
                    text: title,
                    items: [],
                    collapsed: true
                });
            }
            items.get(item.category).items.push({
                text: item.title.replace(/ Release Notes$/, ''),
                link: `/changelog/release_notes/${item.api}.html`
            })
        });

        return [...items.values()];
    },

    async paths() {
        const env = loadEnv('', process.cwd(), "");
        const monitor = env.API_MONITOR_URL || 'https://ebay-api-monitor.rat.md';
        const response = await fetch(new URL('/api/release_notes', monitor), {
            signal: AbortSignal.timeout(30000)
        });
        if (!response.ok) throw new Error('Release notes returned HTTP ' + response.status);
        const data = await response.json();

        return data.result.items.map(item => ({
            params: {
                category: item.category,
                api: item.category + '-' + item.slug,
                title: item.title + ' Release Notes',
                url: item.changelog_url
            },
            content: item.release_notes.map(
                note => `## ${note.version}\n\n${note.content_markdown}`
            ).join('\n\n')
        }));
    }
}

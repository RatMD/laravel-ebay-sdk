import type { Theme } from 'vitepress';
import RatTheme from '@rat.md/vitepress-theme';
import APIReferenceTable from './components/APIReferenceTable.vue';
import DocsBadge from './components/DocsBadge.vue';
import './style.css';

export default {
    extends: RatTheme,
    enhanceApp({ app }) {
        app.component('APIReferenceTable', APIReferenceTable);
        app.component('DocsBadge', DocsBadge);
    },
} satisfies Theme;

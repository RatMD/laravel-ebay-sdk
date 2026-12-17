<template>
    <div class="sdk-home">
        <Section variant="ink" class="hero">
            <div class="intro">
                <div>
                    <Eyebrow>Laravel eBay SDK · v{{ theme.rat.version }} Beta</Eyebrow>
                    <h1>
                        <span class="ebay"><span>e</span><span>B</span><span>a</span><span>y</span></span> meets<br />
                        <span class="laravel">Laravel</span><b>.</b>
                    </h1>
                    <p class="lead">Manage inventory, track orders and receive notifications with one Laravel client for eBay’s REST and Trading APIs.</p>
                    <div class="actions">
                        <Button :href="withBase('/guide/start.html')">Get started <IconArrowRight :size="19" /></Button>
                        <Button variant="outline" :href="withBase('/reference/overview.html')">API reference</Button>
                    </div>
                    <div class="install-command">
                        <button class="install" type="button" @click="copy" aria-label="Copy Composer install command">
                            <span aria-hidden="true">$</span><code>{{ command }}</code>
                            <IconCheck v-if="copied" :size="18" /><IconCopy v-else :size="18" />
                        </button>
                        <span role="status">
                            <Transition name="copy-tip">
                                <span v-if="status" class="copy-tooltip">{{ status }}</span>
                            </Transition>
                        </span>
                    </div>
                </div>

                <div class="demo">
                    <svg viewBox="0 0 500 350" class="parcel" aria-hidden="true">
                        <defs>
                            <pattern id="dots" width="18" height="18" patternUnits="userSpaceOnUse">
                                <circle cx="2" cy="2" r="1" fill="#627071" />
                            </pattern>
                            <pattern id="bars" width="9" height="30" patternUnits="userSpaceOnUse">
                                <path d="M1 0v30m3 0V0m1 0v30m3 0V0" stroke="#15191b" />
                            </pattern>
                        </defs>
                        <rect width="500" height="350" fill="url(#dots)" opacity=".55" />
                        <path d="M58 242C-12 77 176 8 255 155S520 300 442 103"
                            fill="none" stroke="#f9e520" stroke-width="2" stroke-dasharray="6 6" />
                        <path d="M86 46h18m-9 -9v18m310 229h18m-9 -9v18" stroke="#f74b31" stroke-width="3" />
                        <g fill="#202628" stroke="#f74b31" stroke-width="2">
                            <circle cx="58" cy="242" r="31" />
                            <circle cx="442" cy="103" r="31" />
                        </g>
                        <IconCode x="41" y="225" :size="34" color="#fff" />
                        <IconBuildingStore x="425" y="86" :size="34" color="#fff" />
                        <g transform="translate(-65 23) scale(1.26)">
                            <path d="M127 181l120 44 131 -52 -116 -43z" fill="#0f1214" />
                            <g stroke="#14181a" stroke-linejoin="round" stroke-width="3">
                                <path d="M151 62l100 -46 101 46 -101 46z" fill="#fff574" />
                                <path d="M151 62l100 46v105l-100 -46z" fill="#f9e520" />
                                <path d="M251 108l101 -46v105l-101 46z" fill="#e1ae14" />
                            </g>
                            <path d="M193 44l19 -9 100 46v36l-9 -2 -10 10V90z" fill="#f74b31" />
                            <image :href="withBase('/rat.svg')" width="63" height="52" transform="matrix(1 .46 0 1 169 99)" />
                            <g transform="matrix(1 -.46 0 1 270 146)">
                                <rect width="65" height="42" fill="#fff" />
                                <rect x="6" y="6" width="53" height="21" fill="url(#bars)" />
                                <text x="6" y="37" font-size="8" fill="#14181a" font-family="monospace">RAT · 042</text>
                            </g>
                        </g>
                    </svg>
                </div>
            </div>
        </Section>

        <Section edge-top class="guides">
            <Eyebrow>Developer guides</Eyebrow>
            <h2>From sign-in to first sale<span>.</span></h2>
            <div class="topics">
                <Card v-for="item in guides" :key="item.href" shadow="hover">
                    <CardIcon><component :is="item.icon" :size="32" :stroke-width="1.6" /></CardIcon>
                    <CardHeader>
                        <CardTitle as="h3">{{ item.title }}</CardTitle>
                        <CardDescription>{{ item.text }}</CardDescription>
                    </CardHeader>
                    <CardFooter>
                        <Button :href="withBase(item.href)" size="sm" colour="var(--accent-readable)" soft>
                            {{ item.action }}
                        </Button>
                    </CardFooter>
                </Card>
            </div>
            <div class="updates">
                <strong>Moving to v{{ theme.rat.version }}?</strong>
                <TextLink :href="withBase('/guide/upgrade.html')">Upgrade guide</TextLink>
                <TextLink :href="withBase('/reference/deprecations.html')">Retirement dates</TextLink>
                <TextLink :href="withBase('/changelog/feeds.html')">eBay release feeds</TextLink>
            </div>
        </Section>

        <CallToAction>
            <CallToActionContent class="invitation">
                <CallToActionTitle>You have a curious snout?<br />Then run with the rats.</CallToActionTitle>
                <CallToActionDescription>Found a missing eBay call? Share an example or contribute a fix.</CallToActionDescription>
            </CallToActionContent>
            <div class="actions">
                <Button href="https://github.com/RatMD/laravel-ebay-sdk" variant="dark">
                    <IconBrandGithub :size="21" /> View SDK on GitHub
                </Button>
                <Button href="https://rat.md/join-the-rats" variant="light-outline" class="join">Join the rats</Button>
            </div>
        </CallToAction>
    </div>
</template>

<script setup lang="ts">
import { onUnmounted, ref } from 'vue';
import { useData, withBase } from 'vitepress';
import type { RatThemeConfig } from '@rat.md/vitepress-theme/config';
import { Button, Eyebrow, Section } from '@rat.md/fur';
import { Card, CardDescription, CardFooter, CardHeader, CardIcon, CardTitle } from '@rat.md/fur/card';
import { TextLink } from '@rat.md/fur/text-link';
import { CallToAction, CallToActionContent, CallToActionDescription, CallToActionTitle } from '@rat.md/fur/call-to-action';
import { IconArrowRight, IconBuildingStore, IconCode, IconBell, IconBrandGithub, IconCheck, IconCopy, IconKey, IconPackage } from '@tabler/icons-vue';

const { theme } = useData<RatThemeConfig>();
const command = 'composer require ' + theme.value.rat.packageName;
const copied = ref(false);
const status = ref('');
let timer: ReturnType<typeof setTimeout>;

async function copy() {
    try {
        await navigator.clipboard.writeText(command);
        copied.value = true;
        status.value = 'Command copied';
    } catch {
        copied.value = false;
        status.value = 'Select the command to copy it manually.';
    }

    clearTimeout(timer);
    timer = setTimeout(() => {
        copied.value = false;
        status.value = '';
    }, copied.value ? 2000 : 4000);
}

onUnmounted(() => clearTimeout(timer));

const guides = [
    { icon: IconKey, action: 'Set up OAuth', title: 'Connect an account', href: '/guide/authorize.html',
      text: 'Set up OAuth and let a seller authorize your Laravel application.' },
    { icon: IconPackage, action: 'Inspect a request', title: 'Read inventory', href: '/guide/requests.html',
      text: 'Look up an item by SKU, inspect the request and handle the response.' },
    { icon: IconBell, action: 'Configure webhooks', title: 'Receive notifications', href: '/guide/webhook.html',
      text: 'Validate incoming webhooks and process eBay updates as Laravel events.' },
];
</script>

<style scoped>
.hero { background: var(--rat-ink); color: #f5f7f5; }
.intro {
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    align-items: center;
    gap: 6%;
    padding: 70px 0 144px;
}
.hero .eyebrow { color: #ccd5d2; }
h1, .guides h2 { font-weight: 850; letter-spacing: -.055em; line-height: 1.04; }
h1 {
    font-size: clamp(50px, 5.4vw, 78px);
    line-height: 1.07;
    letter-spacing: -.065em;
    margin: 24px 0 25px;
}
/* eBay Skin's four-colour logo palette. */
.ebay span:nth-child(1) { color: #f02d2d; }
.ebay span:nth-child(2) { color: #0968f6; }
.ebay span:nth-child(3) { color: #ffbd14; }
.ebay span:nth-child(4) { color: #92c821; }
.laravel, h2 span { color: var(--color-primary); }
h1 b, .install span { color: var(--color-secondary); }
.lead { font-size: 18px; line-height: 1.65; color: #c6d0cc; max-width: 485px; margin: 24px 0 30px; }
.actions, .install, .updates { display: flex; align-items: center; gap: 12px; }
.actions { flex-wrap: wrap; flex-shrink: 0; }
.install-command { position: relative; width: fit-content; max-width: 100%; margin-top: 24px; }
.install {
    color: #e6ece9;
    font: 14px var(--vp-font-family-mono);
    cursor: pointer;
    text-align: left;
    max-width: 100%;
}
.install code { user-select: all; overflow-wrap: anywhere; }
.install svg { flex-shrink: 0; color: #b7c4c0; }
.install:hover svg { color: var(--color-secondary); }
.copy-tooltip {
    position: absolute;
    bottom: calc(100% + 9px);
    right: -4px;
    z-index: 1;
    width: max-content;
    max-width: 100%;
    padding: 6px 10px;
    background: #101214;
    color: white;
    box-shadow: 0 2px 8px #0003;
    font-size: 13px;
    line-height: 1.4;
    pointer-events: none;
}
@media (prefers-reduced-motion: no-preference) {
    .copy-tip-enter-active { transition: opacity 160ms ease-out, translate 160ms ease-out; }
    .copy-tip-leave-active { transition: opacity 120ms ease-in, translate 120ms ease-in; }
    .copy-tip-enter-from, .copy-tip-leave-to { opacity: 0; translate: 0 5px; }
}
.copy-tooltip::after {
    content: '';
    position: absolute;
    top: 100%;
    right: 8px;
    border: 5px solid transparent;
    border-top-color: #101214;
}
.demo { min-width: 0; max-width: 550px; }
.parcel { display: block; width: 100%; }
.guides { padding: 48px 0 36px; }
.guides h2 { font-size: clamp(36px, 4vw, 62px); }
.topics { display: grid; grid-template-columns: repeat(3, 1fr); margin: 48px 0 36px; gap: 36px; }
.updates { border-top: 1px solid var(--vp-c-divider); padding: 24px 0; flex-wrap: wrap; gap: 12px 26px; font-size: 15px; }
.invitation, .sdk-home .join {
    color: white;
    text-shadow: 0 1px 3px #751c10a6;
}
.sdk-home .join { border-color: white; }
.sdk-home .join:hover, .sdk-home .join:focus-visible { background: #972e1e; }

/* Let the footer edge overlap the invitation on this page only. */
:global(.Layout:has(.sdk-home) > .VPFooter) { margin-top: 0; }

@media (min-width: 1600px) {
    .intro { padding-top: 100px; }
}
@media (max-width: 1100px) {
    h1 { font-size: 58px; }
}
@media (max-width: 920px) {
    .intro, .topics { grid-template-columns: 1fr; gap: 20px; }
    .intro { padding: 62px 0 110px; }
    .demo { width: 100%; margin-inline: auto; }
    .topics { margin: 28px 0; }
}
@media (max-width: 600px) {
    h1 { font-size: 48px; }
}
@media (max-width: 540px) {
    .install { font-size: 12px; gap: 8px; }
    .lead { font-size: 16px; }
    .updates { flex-direction: column; align-items: start; }
}
</style>

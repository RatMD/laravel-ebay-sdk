import { defineConfig, type HeadConfig } from 'vitepress';
import { createRatConfig } from '@rat.md/vitepress-theme/config';
import composer from '../composer.json' with { type: 'json' };
import API from "../docs/changelog/release_notes/[api].paths.js";

const base = process.env.DOCS_BASE || '/laravel-ebay-sdk/';
const canonical = new URL(process.env.DOCS_CANONICAL || process.env.DOCS_SITE_URL || 'https://docs.rat.md/laravel-ebay-sdk/');

const analytics: HeadConfig[] = process.env.NODE_ENV === 'production' ? [
    ['script', {
        defer: 'defer',
        src: 'https://sys.pytes.net/script.js',
        'data-website-id': '4919e1a6-ff21-4f34-b878-014aa91fad01',
        'data-domains': 'docs.rat.md,ratmd.github.io',
    }],
] : [];

const theme = createRatConfig({
    project: 'laravel-ebay-sdk',
    title: 'Laravel eBay SDK',
    packageName: composer.name,
    version: composer.version,
    description: 'Integrate eBay REST and Trading APIs with Laravel.',
    base,
    selector: {
        label: 'eBay SDK',
        mark: '/',
        footerLinks: [{ label: 'All projects', href: 'https://rat.md/projects' }],
    },
    projects: [
        {
            id: 'laravel-ebay-sdk',
            label: 'Laravel eBay SDK',
            description: 'Integrate eBay REST and Trading APIs with Laravel.',
            href: '/',
        },
        {
            id: 'laravel-easybill-sdk',
            label: 'Laravel easybill SDK',
            description: 'Manage customers, invoices and documents with the easybill API.',
            href: '/laravel-easybill-sdk/',
        },
        {
            id: 'laravel-translatable',
            label: 'Laravel Translatable',
            description: 'Translate Eloquent models using a shared translations table.',
            href: '/laravel-translatable/',
        },
    ],
    // Theme 0.1.1 injects the global catalog and a root link on subpaths.
    // Keep the configured Laravel menu without disabling version discovery.
    vitePlugins: [{
        name: 'laravel-project-menu',
        enforce: 'pre',
        transform(source, id) {
            if (!id.endsWith('/@rat.md/vitepress-theme/theme/components/DocsHeader.vue')) return;
            return source
                // Sibling sites share an origin, but each has its own VitePress router and base.
                .replace('withBase(project.href)', 'project.href')
                .replace('<SiteHeaderSelector v-if="selector" v-bind="selector" />',
                    '<div class="vp-raw contents"><SiteHeaderSelector v-if="selector" v-bind="selector" /></div>')
                .replace(/void fetch\('\/projects\.json'\)[\s\S]*?\.catch\(\(\) => \{\}\);/, '')
                .replace(/^ +\.\.\.\(root !== .*'All documentation'.*$/m, '');
        },
    }],
    navigation: [
        { label: 'Guide', href: '/guide/start.html', activeMatch: '/guide/' },
        { label: 'Reference', href: '/reference/overview.html', activeMatch: '/reference/' },
        { label: 'Changelog', href: '/changelog/overview.html', activeMatch: '/changelog/' },
    ],
    socials: [
        { label: 'Laravel eBay SDK on Packagist', image: '/brand-laravel.svg', colour: '#ff2d20', href: 'https://packagist.org/packages/' + composer.name },
        { label: 'GitHub', icon: 'github', colour: '#0969da', href: 'https://github.com/RatMD/laravel-ebay-sdk' },
        { label: 'Release feeds', icon: 'rss', colour: '#f26522', href: 'https://ebay-api-monitor.rat.md/feed/feed.rss.xml' },
    ],
    sidebar: {
        '/guide': [
            {
                text: "Guide",
                items: [
                    { text: "Getting Started", link: "/guide/start.html" },
                    { text: "Configuration", link: "/guide/configuration.html" },
                    { text: "Authorization", link: "/guide/authorize.html" },
                    { text: "Notifications", link: "/guide/webhook.html" },
                    { text: "Marketplace Deletions", link: "/guide/marketplace.html" },
                    { text: "Requests & Responses", link: "/guide/requests.html" },
                    { text: "Upgrade to 0.3.0", link: "/guide/upgrade.html" },
                ]
            },
            {
                text: "Commands",
                items: [
                    { text: "ebay:authorize", link: "/guide/commands/authorize.html" },
                    { text: "ebay:marketplace-token", link: "/guide/commands/marketplace-token.html" },
                ]
            },
            {
                text: "Services",
                items: [
                    { text: "NotificationDispatcherService", link: "/guide/services/notification-dispatcher-service.html" },
                    { text: "SyncListingsService", link: "/guide/services/sync-listings-service.html" },
                ]
            },
            {
                text: "Cookbook",
                items: [
                    { text: "Sync Orders", link: "/guide/cookbook/sync-orders.html" },
                ]
            },
            {
                text: "Known Issues",
                items: [
                    { text: "API Errors", link: "/guide/issues/errors.html" },
                    { text: "Debugging", link: "/guide/issues/debug.html" },
                ]
            },
        ],
        '/reference': [
            {
                text: "Reference",
                collapsed: false,
                items: [
                    { text: "Overview", link: "/reference/overview.html" },
                    { text: "Deprecations", link: "/reference/deprecations.html" },
                    {
                        text: "Events",
                        collapsed: true,
                        items: [
                            { text: "Core Events", link: "/reference/events/core.html" },
                            { text: "eBay Notifications", link: "/reference/events/ebay.html" },
                        ],
                    },
                    {
                        text: "Enums",
                        items: [
                            { text: "AppointmentStatus", link: "/reference/enums/appointment-status.html" },
                            { text: "ApiHost", link: "/reference/enums/api-host.html" },
                            { text: "AuthenticationType", link: "/reference/enums/authentication-type.html" },
                            { text: "AppointmentType", link: "/reference/enums/appointment-type.html" },
                            { text: "AppointmentWindow", link: "/reference/enums/appointment-window.html" },
                            { text: "AuthenticityVerificationReason", link: "/reference/enums/authenticity-verification-reason.html" },
                            { text: "AuthenticityVerificationStatus", link: "/reference/enums/authenticity-verification-status.html" },
                            { text: "AvailabilityType", link: "/reference/enums/availability-type.html" },
                            { text: "CancelRequestState", link: "/reference/enums/cancel-request-state.html" },
                            { text: "CancelState", link: "/reference/enums/cancel-state.html" },
                            { text: "CategoryType", link: "/reference/enums/category-type.html" },
                            { text: "ChargeType", link: "/reference/enums/charge-type.html" },
                            { text: "CollectionMethod", link: "/reference/enums/collection-method.html" },
                            { text: "Condition", link: "/reference/enums/condition.html" },
                            { text: "CountryCode", link: "/reference/enums/country-code.html" },
                            { text: "CurrencyCode", link: "/reference/enums/currency-code.html" },
                            { text: "CustomerServiceMetricType", link: "/reference/enums/customer-service-metric-type.html" },
                            { text: "CustomPolicyType", link: "/reference/enums/custom-policy-type.html" },
                            { text: "CycleType", link: "/reference/enums/cycle-type.html" },
                            { text: "DisputeState", link: "/reference/enums/dispute-state.html" },
                            { text: "DocumentType", link: "/reference/enums/document-type.html" },
                            { text: "EbayFulfillmentProgram", link: "/reference/enums/ebay-fulfillment-program.html" },
                            { text: "EbayInternationalShipping", link: "/reference/enums/ebay-international-shipping.html" },
                            { text: "EbayVaultFulfillmentType", link: "/reference/enums/ebay-vault-fulfillment-type.html" },
                            { text: "EvaluationType", link: "/reference/enums/evaluation-type.html" },
                            { text: "FeedbackType", link: "/reference/enums/feedback-type.html" },
                            { text: "FormatType", link: "/reference/enums/format-type.html" },
                            { text: "FulfillmentInstructionsType", link: "/reference/enums/fulfillment-instructions-type.html" },
                            { text: "HTTPMethod", link: "/reference/enums/http-method.html" },
                            { text: "Language", link: "/reference/enums/language.html" },
                            { text: "LengthUnitOfMeasure", link: "/reference/enums/length-unit-of-measure.html" },
                            { text: "LineItemFulfillmentStatus", link: "/reference/enums/line-item-fulfillment-status.html" },
                            { text: "ListingDuration", link: "/reference/enums/listing-duration.html" },
                            { text: "ListingFormat", link: "/reference/enums/listing-format.html" },
                            { text: "Marketplace", link: "/reference/enums/marketplace.html" },
                            { text: "MarketplaceId", link: "/reference/enums/marketplace-id.html" },
                            { text: "MinimumAdvertisedPriceHandling", link: "/reference/enums/minimum-advertised-price-handling.html" },
                            { text: "OrderFulfillmentStatus", link: "/reference/enums/order-fulfillment-status.html" },
                            { text: "OrderPaymentStatus", link: "/reference/enums/order-payment-status.html" },
                            { text: "PackageType", link: "/reference/enums/package-type.html" },
                            { text: "PaymentMethodType", link: "/reference/enums/payment-method-type.html" },
                            { text: "PaymentStatus", link: "/reference/enums/payment-status.html" },
                            { text: "PaymentsProgramType", link: "/reference/enums/payments-program-type.html" },
                            { text: "Program", link: "/reference/enums/program.html" },
                            { text: "ProgramType", link: "/reference/enums/program-type.html" },
                            { text: "RefundStatus", link: "/reference/enums/refund-status.html" },
                            { text: "ReportType", link: "/reference/enums/report-type.html" },
                            { text: "ResponsiblePersonType", link: "/reference/enums/responsible-person-type.html" },
                            { text: "ShippingServiceType", link: "/reference/enums/shipping-service-type.html" },
                            { text: "SigningKeyCipher", link: "/reference/enums/signing-key-cipher.html" },
                            { text: "SiteCode", link: "/reference/enums/site-code.html" },
                            { text: "SoldFormat", link: "/reference/enums/sold-format.html" },
                            { text: "SoldOn", link: "/reference/enums/sold-on.html" },
                            { text: "TaxIdentifierType", link: "/reference/enums/tax-identifier-type.html" },
                            { text: "TaxType", link: "/reference/enums/tax-type.html" },
                            { text: "TimeDurationUnit", link: "/reference/enums/time-duration-unit.html" },
                            { text: "TrafficReportDimension", link: "/reference/enums/traffic-report-dimension.html" },
                            { text: "TrafficReportMetric", link: "/reference/enums/traffic-report-metric.html" },
                            { text: "TranslationContext", link: "/reference/enums/translation-context.html" },
                            { text: "TranslationLanguage", link: "/reference/enums/translation-language.html" },
                            { text: "WeightUnitOfMeasure", link: "/reference/enums/weight-unit-of-measure.html" },
                        ],
                        collapsed: true
                    },
                ]
            },
            {
                text: "APIs",
                collapsed: false,
                items: [
                    {
                        text: "Buying APIs",
                        items: [
                            { text: "BrowseAPI", link: "/reference/buying-apis/browse-api.html" },
                            { text: "CharityAPI", link: "/reference/buying-apis/charity-api.html" },
                            { text: "OrderAPI v1", link: "/reference/buying-apis/order-api-v1.html" },
                            { text: "CatalogAPI", link: "/reference/buying-apis/catalog-api.html" },
                            { text: "DealAPI", link: "/reference/buying-apis/deal-api.html" },
                            { text: "FeedAPI", link: "/reference/buying-apis/feed-api.html" },
                            { text: "FeedBetaAPI", link: "/reference/buying-apis/feed-beta-api.html" },
                            { text: "IdentityAPI", link: "/reference/buying-apis/identity-api.html" },
                            { text: "MarketingAPI", link: "/reference/buying-apis/marketing-api.html" },
                            { text: "MarketingBetaAPI", link: "/reference/buying-apis/marketing-beta-api.html" },
                            { text: "OfferAPI", link: "/reference/buying-apis/offer-api.html" },
                            { text: "OrderAPI", link: "/reference/buying-apis/order-api.html" },
                            { text: "TaxonomyAPI", link: "/reference/buying-apis/taxonomy-api.html" },
                            { text: "TranslationAPI", link: "/reference/buying-apis/translation-api.html" },
                        ],
                        collapsed: true
                    },
                    {
                        text: "Developer APIs",
                        items: [
                            { text: "AnalyticsAPI", link: "/reference/developer-apis/analytics-api.html" },
                            { text: "ClientRegistrationAPI", link: "/reference/developer-apis/client-registration-api.html" },
                            { text: "KeyManagementAPI", link: "/reference/developer-apis/key-management-api.html" },
                        ],
                        collapsed: true
                    },
                    {
                        text: "Selling APIs",
                        items: [
                            { text: "AccountAPI", link: "/reference/selling-apis/account-api.html" },
                            { text: "AccountAPI v2", link: "/reference/selling-apis/account-api-v2.html" },
                            { text: "eDelivery International Shipping", link: "/reference/selling-apis/edelivery-international-shipping-api.html" },
                            { text: "LogisticsAPI", link: "/reference/selling-apis/logistics-api.html" },
                            { text: "PostOrderAPI", link: "/reference/selling-apis/post-order-api.html" },
                            { text: "VeROAPI v2", link: "/reference/selling-apis/vero-api-v2.html" },
                            { text: "AnalyticsAPI", link: "/reference/selling-apis/analytics-api.html" },
                            { text: "CatalogAPI", link: "/reference/selling-apis/catalog-api.html" },
                            { text: "ComplianceAPI", link: "/reference/selling-apis/compliance-api.html" },
                            { text: "FeedAPI", link: "/reference/selling-apis/feed-api.html" },
                            { text: "FeedbackAPI", link: "/reference/selling-apis/feedback-api.html" },
                            { text: "FinancesAPI", link: "/reference/selling-apis/finances-api.html" },
                            { text: "FulfillmentAPI", link: "/reference/selling-apis/fulfillment-api.html" },
                            { text: "IdentityAPI", link: "/reference/selling-apis/identity-api.html" },
                            { text: "InventoryAPI", link: "/reference/selling-apis/inventory-api.html" },
                            { text: "LeadsAPI", link: "/reference/selling-apis/leads-api.html" },
                            { text: "MarketingAPI", link: "/reference/selling-apis/marketing-api.html" },
                            { text: "MediaAPI", link: "/reference/selling-apis/media-api.html" },
                            { text: "MessageAPI", link: "/reference/selling-apis/message-api.html" },
                            { text: "MetadataAPI", link: "/reference/selling-apis/metadata-api.html" },
                            { text: "NegotiationAPI", link: "/reference/selling-apis/negotiation-api.html" },
                            { text: "NotificationAPI", link: "/reference/selling-apis/notification-api.html" },
                            { text: "RecommendationAPI", link: "/reference/selling-apis/recommendation-api.html" },
                            { text: "StoresAPI", link: "/reference/selling-apis/stores-api.html" },
                            { text: "TaxonomyAPI", link: "/reference/selling-apis/taxonomy-api.html" },
                            { text: "TranslationAPI", link: "/reference/selling-apis/translation-api.html" },
                        ],
                        collapsed: true
                    },
                    {
                        text: "Traditional APIs",
                        items: [
                            { text: "Account", link: "/reference/selling-apis/traditional/account.html" },
                            { text: "Communication", link: "/reference/selling-apis/traditional/communication.html" },
                            { text: "Listing", link: "/reference/selling-apis/traditional/listing.html" },
                            { text: "Metadata", link: "/reference/selling-apis/traditional/metadata.html" },
                            { text: "Order", link: "/reference/selling-apis/traditional/order.html" },
                            { text: "Special", link: "/reference/selling-apis/traditional/special.html" },
                            { text: "Stores", link: "/reference/selling-apis/traditional/stores.html" },
                        ],
                        collapsed: true
                    },
                ],
            },
        ],
        '/changelog': [
            {
                text: "Changelog",
                collapsed: false,
                items: [
                    { text: "Overview", link: "/changelog/overview.html" },
                    { text: "Release Feeds", link: "/changelog/feeds.html" },
                    { text: "SDK Changes", link: "/changelog/changes.html" },
                ]
            },
            {
                text: "Release Notes",
                collapsed: false,
                items: await API.items()
            }
        ]
    },
});

theme.themeConfig!.rat.footer.socials = theme.themeConfig!.rat.socials;
theme.themeConfig!.rat.footer.note = 'This independent SDK is not affiliated with or endorsed by eBay Inc.';

export default defineConfig({
    ...theme,
    cleanUrls: false,
    srcDir: "docs",
    sitemap: {
        hostname: canonical.origin,
        transformItems: items => items.map(item => ({ ...item, url: new URL(item.url, canonical).href })),
        lastmodDateOnly: true
    },
    lastUpdated: true,
    transformHead(ctx) {
        if (ctx.page === '404.md') return [];
        const path = ctx.page.replace(/(^|\/)index\.md$/, '$1').replace(/\.md$/, '.html');
        const url = new URL(path, canonical).href;
        const { siteData, pageData } = ctx;
        const title = pageData.title && pageData.title !== siteData.title
            ? `${pageData.title} | ${siteData.title}`
            : siteData.title;
        const description = pageData.description || siteData.description;
        const image = new URL('social/laravel-ebay-sdk-', canonical).href;
        const alt = `${siteData.title} — ${composer.name}`;
        return [
            ['link', { rel: 'canonical', href: url }],
            ['meta', { property: 'og:type', content: 'website' }],
            ['meta', { property: 'og:site_name', content: siteData.title }],
            ['meta', { property: 'og:title', content: title }],
            ['meta', { property: 'og:description', content: description }],
            ['meta', { property: 'og:url', content: url }],
            ['meta', { property: 'og:image', content: `${image}og-1200x630.jpg` }],
            ['meta', { property: 'og:image:type', content: 'image/jpeg' }],
            ['meta', { property: 'og:image:width', content: '1200' }],
            ['meta', { property: 'og:image:height', content: '630' }],
            ['meta', { property: 'og:image:alt', content: alt }],
            ['meta', { name: 'twitter:card', content: 'summary_large_image' }],
            ['meta', { name: 'twitter:title', content: title }],
            ['meta', { name: 'twitter:description', content: description }],
            ['meta', { name: 'twitter:image', content: `${image}twitter-1200x600.jpg` }],
            ['meta', { name: 'twitter:image:alt', content: alt }],
        ];
    },
    transformPageData(pageData) {
        const section = pageData.relativePath.split('/')[0];
        pageData.frontmatter.pageHeader ??= {
            eyebrow: section === 'guide' ? 'Guide' : section === 'changelog' ? 'Changelog' : 'Reference',
        };
        if (pageData?.params?.title) {
            pageData.frontmatter.title = pageData.params.title;
            pageData.title = `${pageData.params.title}`;
        }
    },
    head: [
        ...(theme.head ?? []),
        ...analytics,
        [
            'link',
            {
                rel: 'alternate',
                type: 'application/atom+xml',
                title: 'eBay API Release Notes (Atom)',
                href: 'https://ebay-api-monitor.rat.md/feed/feed.atom.xml',
            }
        ],
        [
            'link',
            {
                rel: 'alternate',
                type: 'application/feed+json',
                title: 'eBay API Release Notes (JSON)',
                href: 'https://ebay-api-monitor.rat.md/feed/feed.json',
            }
        ],
        [
            'link',
            {
                rel: 'alternate',
                type: 'application/rss+xml',
                title: 'eBay API Release Notes (RSS)',
                href: 'https://ebay-api-monitor.rat.md/feed/feed.rss.xml',
            }
        ],
    ],
});

/*
 * The one list of modules the administration offers.
 *
 * The top-bar search, the app drawer and any future shortcut all read this
 * list, so adding a module is a single edit here. `icon` names a symbol in
 * the page's sprite; `accent` names a tint in `base/accents.css`.
 */

export const APPS = [
    {
        id: 'dashboard',
        name: 'Dashboard',
        description: 'Site overview and key figures',
        icon: 'home',
        href: '#dashboard',
        accent: 'indigo',
        keywords: ['home', 'overview', 'stats'],
    },
    {
        id: 'articles',
        name: 'Articles',
        description: 'Write, edit and publish stories',
        icon: 'file-text',
        href: '#articles',
        accent: 'indigo',
        keywords: ['posts', 'blog', 'content'],
    },
    {
        id: 'pages',
        name: 'Pages',
        description: 'Manage the static pages of the site',
        icon: 'file',
        href: '#pages',
        accent: 'indigo',
        keywords: ['content', 'landing'],
    },
    {
        id: 'media',
        name: 'Media',
        description: 'Images, video and documents',
        icon: 'image',
        href: '#media',
        accent: 'indigo',
        keywords: ['files', 'uploads', 'library'],
    },
    {
        id: 'comments',
        name: 'Comments',
        description: 'Moderate reader conversations',
        icon: 'message-circle',
        href: '#comments',
        accent: 'indigo',
        badge: '7',
        keywords: ['replies', 'discussion', 'moderation'],
    },
    {
        id: 'users',
        name: 'Users',
        description: 'People, roles and permissions',
        icon: 'users',
        href: '#users',
        accent: 'indigo',
        keywords: ['accounts', 'team', 'members'],
    },
    {
        id: 'appearance',
        name: 'Appearance',
        description: 'Theme, menus and branding',
        icon: 'palette',
        href: '#appearance',
        accent: 'indigo',
        keywords: ['design', 'theme', 'menu'],
    },
    {
        id: 'analytics',
        name: 'Analytics',
        description: 'Traffic and audience insights',
        icon: 'bar-chart',
        href: '#analytics',
        accent: 'indigo',
        keywords: ['traffic', 'visitors', 'reports'],
    },
    {
        id: 'settings',
        name: 'Settings',
        description: 'Site configuration and tools',
        icon: 'settings',
        href: '#settings',
        accent: 'indigo',
        keywords: ['config', 'preferences', 'tools'],
    },
];

/**
 * Narrows the module list to the ones matching what was typed.
 *
 * The name, the description and the hidden keywords are all searched, so
 * "upload" finds Media even though the word is not in its title.
 *
 * @param {string} query
 * @returns {typeof APPS}
 */
export function filterModules(query) {
    const term = query.trim().toLowerCase();

    if ('' === term) {
        return APPS;
    }

    return APPS.filter((app) => {
        const haystack = [app.name, app.description, ...(app.keywords ?? [])]
            .join(' ')
            .toLowerCase();

        return haystack.includes(term);
    });
}

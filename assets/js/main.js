/*
 * The script the page loads as a module. It registers the shared stores and
 * the component factories on Alpine, then starts Alpine.
 *
 * Nothing else runs on its own: every behaviour is attached in the markup
 * with `x-data`, so a reader can find it from the HTML.
 */

import Alpine from 'alpinejs';

import { createAppDrawerStore, createDrawerPanel } from './components/app-drawer.js';
import { createDashboardPage } from './components/dashboard.js';
import { createSearchBox } from './components/search.js';
import { createThemeStore } from './components/theme.js';
import { createUserMenu } from './components/user-menu.js';

const theme = createThemeStore();

Alpine.store('theme', theme);
Alpine.store('appDrawer', createAppDrawerStore());

Alpine.data('drawerPanel', createDrawerPanel);
Alpine.data('userMenu', createUserMenu);
Alpine.data('searchBox', createSearchBox);
Alpine.data('dashboardPage', createDashboardPage);

// The page loads without a paint flash; drawing the saved mode now keeps the
// first frame consistent even before Alpine has taken over.
theme.init();

window.Alpine = Alpine;
Alpine.start();

// Read through the store Alpine made reactive, so the page reacts to a change
// in the operating system.
Alpine.store('theme').watchSystem();

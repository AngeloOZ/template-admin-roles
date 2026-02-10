import '../css/app.css';

import { AlertModalProvider } from '@/contexts/AlertModalContext';
import { AlertToastProvider } from '@/contexts/AlertToastContext';
import { createInertiaApp } from '@inertiajs/react';
import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import GoogleMapsProvider from './components/maps/GoogleMapsProvider';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) => {
        const featurePages = import.meta.glob('./features/**/pages/**/*.tsx');
        let featurePath;

        if (name.includes('/')) {
            const [prefix, ...rest] = name.split('/');
            const capitalizedPrefix = prefix.charAt(0).toUpperCase() + prefix.slice(1);
            const fileName = rest.join('/');

            featurePath = Object.keys(featurePages).find((path) => {
                const regex = new RegExp(`features/${capitalizedPrefix}/pages/${fileName}\\.tsx$`, 'i');
                return regex.test(path);
            });

            if (!featurePath) {
                featurePath = Object.keys(featurePages).find((path) => {
                    const regex = new RegExp(`features/${prefix}/pages/${fileName}\\.tsx$`, 'i');
                    return regex.test(path);
                });
            }
        }

        if (!featurePath) {
            featurePath = Object.keys(featurePages).find((path) => {
                const regex = new RegExp(`/${name}\\.tsx$`, 'i');
                return regex.test(path);
            });
        }

        if (featurePath) {
            return featurePages[featurePath]();
        }

        throw new Error(`Page component not found for route: ${name}`);
    },
    setup({ el, App, props }) {
        const root = createRoot(el);

        root.render(
            <StrictMode>
                <AlertModalProvider>
                    <AlertToastProvider>
                        <GoogleMapsProvider>
                            <App {...props} />
                        </GoogleMapsProvider>
                    </AlertToastProvider>
                </AlertModalProvider>
            </StrictMode>
        );
    },
    progress: {
        color: '#4B5563',
    },
});

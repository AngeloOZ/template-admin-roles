const Ziggy = {
    url: 'http:\/\/localhost:9100',
    port: 8000,
    defaults: {},
    routes: {
        scribe: { uri: 'docs', methods: ['GET', 'HEAD'] },
        'scribe.postman': { uri: 'docs.postman', methods: ['GET', 'HEAD'] },
        'scribe.openapi': { uri: 'docs.openapi', methods: ['GET', 'HEAD'] },
        'boost.browser-logs': {
            uri: '_boost\/browser-logs',
            methods: ['POST'],
        },
        login: { uri: 'login', methods: ['GET', 'HEAD'] },
        'auth.login': { uri: 'login', methods: ['POST'] },
        'auth.logout': { uri: 'logout', methods: ['POST'] },
        'password.request': {
            uri: 'forgot-password',
            methods: ['GET', 'HEAD'],
        },
        'password.reset': {
            uri: 'reset-password\/{token}',
            methods: ['GET', 'HEAD'],
            parameters: ['token'],
        },
        'password.email': { uri: 'forgot-password', methods: ['POST'] },
        'password.update': { uri: 'reset-password', methods: ['POST'] },
        'verification.notice': {
            uri: 'email\/verify',
            methods: ['GET', 'HEAD'],
        },
        'verification.verify': {
            uri: 'email\/verify\/{id}\/{hash}',
            methods: ['GET', 'HEAD'],
            parameters: ['id', 'hash'],
        },
        'verification.send': {
            uri: 'email\/verification-notification',
            methods: ['POST'],
        },
        'password.confirm': {
            uri: 'user\/confirm-password',
            methods: ['GET', 'HEAD'],
        },
        'password.confirmation': {
            uri: 'user\/confirmed-password-status',
            methods: ['GET', 'HEAD'],
        },
        'password.confirm.store': {
            uri: 'user\/confirm-password',
            methods: ['POST'],
        },
        'sanctum.csrf-cookie': {
            uri: 'sanctum\/csrf-cookie',
            methods: ['GET', 'HEAD'],
        },
        'auth.register': { uri: 'register', methods: ['POST'] },
        'api.auth.register': { uri: 'api\/auth\/register', methods: ['POST'] },
        'api.auth.login': { uri: 'api\/auth\/login', methods: ['POST'] },
        'api.auth.logout': { uri: 'api\/auth\/logout', methods: ['POST'] },
        'api.auth.user': { uri: 'api\/auth\/user', methods: ['GET', 'HEAD'] },
        'permissions.index': { uri: 'permissions', methods: ['GET', 'HEAD'] },
        'roles.index': { uri: 'roles', methods: ['GET', 'HEAD'] },
        'roles.create': { uri: 'roles\/create', methods: ['GET', 'HEAD'] },
        'roles.store': { uri: 'roles', methods: ['POST'] },
        'roles.sync-permissions': {
            uri: 'roles\/{id}\/permissions',
            methods: ['PUT'],
            parameters: ['id'],
        },
        'api.permissions.list': {
            uri: 'api\/permissions',
            methods: ['GET', 'HEAD'],
        },
        'users.index': { uri: 'users', methods: ['GET', 'HEAD'] },
        'api.users.list': { uri: 'api\/users', methods: ['GET', 'HEAD'] },
        home: { uri: '\/', methods: ['GET', 'HEAD'] },
        register: { uri: 'register', methods: ['GET', 'HEAD'] },
        dashboard: { uri: 'dashboard', methods: ['GET', 'HEAD'] },
        pruebas: { uri: 'pruebas', methods: ['GET', 'HEAD'] },
        'profile.edit': { uri: 'settings\/profile', methods: ['GET', 'HEAD'] },
        'profile.update': { uri: 'settings\/profile', methods: ['PATCH'] },
        'profile.destroy': { uri: 'settings\/profile', methods: ['DELETE'] },
        'user-password.edit': {
            uri: 'settings\/password',
            methods: ['GET', 'HEAD'],
        },
        'user-password.update': { uri: 'settings\/password', methods: ['PUT'] },
        'appearance.edit': {
            uri: 'settings\/appearance',
            methods: ['GET', 'HEAD'],
        },
        'storage.local': {
            uri: 'storage\/{path}',
            methods: ['GET', 'HEAD'],
            wheres: { path: '.*' },
            parameters: ['path'],
        },
    },
};
if (typeof window !== 'undefined' && typeof window.Ziggy !== 'undefined') {
    Object.assign(Ziggy.routes, window.Ziggy.routes);
}
export { Ziggy };

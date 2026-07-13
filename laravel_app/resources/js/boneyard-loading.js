import { renderBones, snapshotBones } from 'boneyard-js';

const modules = import.meta.glob('./bones/*.bones.json', {
    eager: true,
    import: 'default',
});

const bonesByName = new Map(
    Object.entries(modules).map(([path, bones]) => [
        path.split('/').pop().replace('.bones.json', ''),
        bones,
    ]),
);

const isBuildMode = () => window.__BONEYARD_BUILD === true;

const resolveResponsive = (bones, width) => {
    if (!bones) {
        return null;
    }

    if (!bones.breakpoints) {
        return bones;
    }

    const breakpoints = Object.keys(bones.breakpoints)
        .map(Number)
        .filter((value) => Number.isFinite(value))
        .sort((a, b) => a - b);

    if (breakpoints.length === 0) {
        return null;
    }

    const match = [...breakpoints].reverse().find((breakpoint) => width >= breakpoint) ?? breakpoints[0];

    return bones.breakpoints[match] ?? null;
};

const renderLoader = (loader) => {
    const name = loader.dataset.boneyardLoader;
    const registeredBones = bonesByName.get(name);
    const activeBones = resolveResponsive(registeredBones, loader.getBoundingClientRect().width || window.innerWidth);

    loader.dataset.boneyardReady = activeBones ? 'true' : 'false';

    if (!activeBones) {
        return;
    }

    loader.innerHTML = renderBones(activeBones, '#dce9f1', false);
};

const setLoaderState = (loader, loading) => {
    const busyTargetSelector = loader.dataset.boneyardBusyTarget;
    const busyTarget = busyTargetSelector ? document.querySelector(busyTargetSelector) : loader.parentElement;

    if (loading) {
        renderLoader(loader);
        loader.hidden = false;
        loader.setAttribute('aria-hidden', 'true');
        busyTarget?.setAttribute('aria-busy', 'true');
        return;
    }

    loader.hidden = true;
    busyTarget?.setAttribute('aria-busy', 'false');
};

const setLoading = (name, loading, root = document) => {
    root
        .querySelectorAll(`[data-boneyard-loader="${CSS.escape(name)}"]`)
        .forEach((loader) => setLoaderState(loader, loading));
};

const initBuildCapture = () => {
    window.__BONEYARD_SNAPSHOT = snapshotBones;
    document.body.classList.add('boneyard-build-mode');

    document.querySelectorAll('[data-boneyard]').forEach((fixture) => {
        fixture.hidden = false;
        fixture.setAttribute('aria-hidden', 'true');
        fixture.classList.add('boneyard-capture--active');
    });
};

const initMediaLoaders = () => {
    document.querySelectorAll('[data-boneyard-media]').forEach((media) => {
        const image = media.querySelector('img');
        const loader = media.querySelector('[data-boneyard-loader]');

        if (!image || !loader) {
            return;
        }

        const finish = (state) => {
            media.classList.add(`boneyard-media--${state}`);
            media.setAttribute('aria-busy', 'false');
            setLoaderState(loader, false);
        };

        if (image.complete) {
            finish(image.naturalWidth > 0 ? 'loaded' : 'error');
            return;
        }

        media.setAttribute('aria-busy', 'true');
        setLoaderState(loader, true);

        image.addEventListener('load', () => finish('loaded'), { once: true });
        image.addEventListener('error', () => finish('error'), { once: true });
    });
};

const init = () => {
    if (isBuildMode()) {
        initBuildCapture();
        return;
    }

    document.querySelectorAll('[data-boneyard-loader]').forEach((loader) => {
        if (!loader.hidden) {
            renderLoader(loader);
        }
    });

    initMediaLoaders();
};

window.CalcaBoneyard = {
    setLoading,
    renderLoader,
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
} else {
    init();
}

window.addEventListener('resize', () => {
    document.querySelectorAll('[data-boneyard-loader]:not([hidden])').forEach(renderLoader);
});

export function isCurrentPath(currentPath, href) {
    if (href === '/' || href === '/admin') return currentPath === href;
    return currentPath === href || currentPath.startsWith(`${href}/`);
}

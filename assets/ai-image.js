/* global document, MutationObserver */
(() => {
    'use strict';
    const selector = 'img[data-polycode-wpe-ai-label]';
    const wrap = (img) => {
        if (img.closest('.polycode-wpe-ai-image') || !img.parentNode) return;
        const target = img.closest('picture') || img;
        const label = img.getAttribute('data-polycode-wpe-ai-label');
        if (!label || !target.parentNode) return;
        const wrapper = document.createElement('span');
        wrapper.className = 'polycode-wpe-ai-image';
        const notice = document.createElement('span');
        notice.className = 'polycode-wpe-ai-label';
        notice.textContent = label;
        // Move standard alignment classes onto the wrapper, preserving all other attributes.
        ['alignleft', 'alignright', 'aligncenter', 'alignnone'].forEach((name) => {
            if (img.classList.contains(name)) {
                wrapper.classList.add(name);
                img.classList.remove(name);
            }
        });
        target.parentNode.insertBefore(wrapper, target);
        wrapper.append(notice, target);
    };
    const scan = (root) => {
        if (root.nodeType !== 1 && root.nodeType !== 9) return;
        if (root.matches && root.matches(selector)) wrap(root);
        root.querySelectorAll(selector).forEach(wrap);
    };
    const start = () => {
        scan(document);
        if (!document.body || typeof MutationObserver === 'undefined') return;
        const observer = new MutationObserver((records) => {
            records.forEach((record) => record.addedNodes.forEach(scan));
        });
        observer.observe(document.body, { childList: true, subtree: true });
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
    } else {
        start();
    }
})();

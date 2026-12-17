/*!
 * Color mode toggler for Bootstrap 5.3+
 * Based on https://getbootstrap.com/docs/5.3/customize/color-modes/
 */
(() => {
    'use strict'

    const getStoredTheme = () => localStorage.getItem('yai-theme')
    const setStoredTheme = theme => localStorage.setItem('yai-theme', theme)

    const getPreferredTheme = () => {
        const stored = getStoredTheme()
        if (stored) return stored
        return 'light'
    }

    const setTheme = theme => {
        document.documentElement.setAttribute('data-bs-theme', theme)
    }

    const updateToggle = theme => {
        const toggle = document.getElementById('theme-toggle')
        if (!toggle) return
        toggle.textContent = theme === 'dark' ? '☀' : '🌙'
        toggle.setAttribute(
            'aria-label',
            theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
        )
    }

    setTheme(getPreferredTheme())

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        if (!getStoredTheme()) {
            const theme = getPreferredTheme()
            setTheme(theme)
            updateToggle(theme)
        }
    })

    const initToggle = () => {
        updateToggle(getPreferredTheme())
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initToggle)
    } else {
        initToggle()
    }

    document.addEventListener('click', (e) => {
        const toggle = e.target.closest('#theme-toggle')
        if (!toggle) return
        const newTheme = document.documentElement.getAttribute('data-bs-theme') === 'dark'
            ? 'light'
            : 'dark'
        setStoredTheme(newTheme)
        setTheme(newTheme)
        updateToggle(newTheme)
    })
})()

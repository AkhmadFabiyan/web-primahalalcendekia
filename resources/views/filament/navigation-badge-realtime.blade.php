@auth
    <script data-navigate-once>
        (() => {
            if (window.__phcNavigationBadgesRealtime) {
                return
            }

            window.__phcNavigationBadgesRealtime = true

            const endpoint = @js(route('navigation-badges.snapshot'))
            let refreshTimer = null
            let fallbackTimer = null
            let fallbackDelay = 30000
            let lastEventId = null

            const applyBadges = (badges) => {
                Object.entries(badges).forEach(([path, count]) => {
                    document.querySelectorAll('a[href]').forEach((link) => {
                        if (new URL(link.href, window.location.origin).pathname !== path) {
                            return
                        }

                        const badge = link.querySelector('.fi-badge-label')

                        if (badge) {
                            badge.textContent = String(count)
                            badge.closest('.fi-sidebar-item-badge-ctn, .fi-badge')?.setAttribute('aria-live', 'polite')
                        }
                    })
                })
            }

            const refreshBadges = async () => {
                if (document.hidden || !navigator.onLine) {
                    return
                }

                try {
                    const response = await fetch(endpoint, {
                        headers: {
                            Accept: 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    })

                    if (!response.ok) {
                        return
                    }

                    const payload = await response.json()
                    applyBadges(payload.badges ?? {})

                    window.Livewire?.dispatch('phc-realtime-data-changed')
                } catch {
                    // Reconnect berikutnya akan memicu satu sinkronisasi baru.
                }
            }

            const scheduleRefresh = (event = {}) => {
                if (event.event_id && event.event_id === lastEventId) {
                    return
                }

                lastEventId = event.event_id ?? lastEventId
                clearTimeout(refreshTimer)
                refreshTimer = setTimeout(refreshBadges, 750)
            }

            const stopFallback = () => {
                clearTimeout(fallbackTimer)
                fallbackTimer = null
                fallbackDelay = 30000
            }

            const scheduleFallback = () => {
                if (fallbackTimer || document.hidden || !navigator.onLine) {
                    return
                }

                fallbackTimer = setTimeout(async () => {
                    fallbackTimer = null
                    await refreshBadges()
                    fallbackDelay = Math.min(fallbackDelay * 2, 300000)
                    scheduleFallback()
                }, fallbackDelay)
            }

            const subscribe = () => {
                if (!window.Echo || window.__phcNavigationBadgesSubscribed) {
                    return
                }

                window.__phcNavigationBadgesSubscribed = true
                window.Echo.private('navigation-badges')
                    .listen('.navigation.badges.changed', scheduleRefresh)

                const connection = window.Echo.connector.pusher.connection
                connection.bind('connected', () => {
                    stopFallback()
                    refreshBadges()
                })
                connection.bind('disconnected', scheduleFallback)
                connection.bind('unavailable', scheduleFallback)
                connection.bind('failed', scheduleFallback)
            }

            window.addEventListener('EchoLoaded', subscribe)
            window.addEventListener('online', () => {
                if (window.Echo?.connector?.pusher?.connection?.state === 'connected') {
                    refreshBadges()
                } else {
                    scheduleFallback()
                }
            })
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    clearTimeout(fallbackTimer)
                    fallbackTimer = null
                } else if (window.Echo?.connector?.pusher?.connection?.state !== 'connected') {
                    scheduleFallback()
                }
            })
            subscribe()
        })()
    </script>
@endauth

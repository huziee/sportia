window.SportiaGame = {
    init({ moveUrl, resetUrl, csrfToken, onState, adDelay = null, adTrigger = null, renderDelay = 220 }) {
        let adShown = false;
        let endAdShown = false;
        let adTimerId = null;
        let successfulMoves = 0;
        const midModalElement = document.getElementById('midGameAdModal');
        const midModal = midModalElement && window.bootstrap ? new window.bootstrap.Modal(midModalElement) : null;
        const endModalElement = document.getElementById('endGameAdModal');
        const endModal = endModalElement && window.bootstrap ? new window.bootstrap.Modal(endModalElement) : null;

        function showMidGameAd() {
            if (!midModal || adShown) {
                return;
            }

            midModal.show();
            adShown = true;
        }

        function scheduleMidGameAd() {
            if (!midModal || adDelay === null) {
                return;
            }

            window.clearTimeout(adTimerId);
            adTimerId = window.setTimeout(() => {
                showMidGameAd();
            }, adDelay);
        }

        function shouldTriggerMidAd(phase) {
            return Boolean(
                adTrigger &&
                !adShown &&
                adTrigger.phase === phase &&
                successfulMoves >= adTrigger.count
            );
        }

        function showEndGameAdIfNeeded(state) {
            if (!endModal || endAdShown || !state?.complete) {
                return;
            }

            endModal.show();
            endAdShown = true;
        }

        async function post(url, payload = {}) {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            });

            if (!response.ok) {
                throw new Error('Request failed.');
            }

            const json = await response.json();
            const delay = payload && Object.keys(payload).length ? renderDelay : 0;

            if (delay > 0) {
                await new Promise((resolve) => window.setTimeout(resolve, delay));
            }

            onState(json.state, json);
            showEndGameAdIfNeeded(json.state);

            return json;
        }

        scheduleMidGameAd();

        return {
            async move(payload) {
                if (shouldTriggerMidAd('before')) {
                    showMidGameAd();
                    return null;
                }

                const result = await post(moveUrl, payload);
                successfulMoves += 1;

                if (shouldTriggerMidAd('after')) {
                    showMidGameAd();
                }

                return result;
            },
            reset() {
                window.clearTimeout(adTimerId);
                adShown = false;
                endAdShown = false;
                successfulMoves = 0;
                midModal?.hide();
                endModal?.hide();
                scheduleMidGameAd();

                return post(resetUrl);
            },
        };
    },

    setArenaState(arenaElement, result) {
        if (!arenaElement) {
            return;
        }

        arenaElement.classList.remove('is-win', 'is-loss', 'is-draw');

        if (!result) {
            return;
        }

        const arenaState = result === 'win' ? 'is-win' : result === 'loss' ? 'is-loss' : 'is-draw';
        arenaElement.classList.add(arenaState);
    },

    pulseTiles(selector) {
        document.querySelectorAll(selector).forEach((tile) => {
            tile.classList.add('is-win-flash');
            window.setTimeout(() => tile.classList.remove('is-win-flash'), 800);
        });
    },
};

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('.btn-neon, .btn-ghost-neon, .clay-button');

    if (!trigger) {
        return;
    }

    const rect = trigger.getBoundingClientRect();
    trigger.style.setProperty('--ripple-x', `${event.clientX - rect.left}px`);
    trigger.style.setProperty('--ripple-y', `${event.clientY - rect.top}px`);
    trigger.classList.remove('is-rippling');
    window.requestAnimationFrame(() => trigger.classList.add('is-rippling'));
    window.setTimeout(() => trigger.classList.remove('is-rippling'), 620);
});

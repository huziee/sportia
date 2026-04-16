<div class="modal fade" id="endGameAdModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-5 overflow-hidden">
            <div class="modal-body p-4 p-lg-5">
                <div class="section-kicker mb-3"><i class="bi bi-badge-ad-fill"></i> End of game ad</div>
                <h3 class="font-display mb-3">Google Ads modal placeholder</h3>
                <p class="text-secondary mb-0">Show your replaceable Google Ads block right after the match ends, before
                    the player starts the next round.</p>
                @include('partials.google-ads-placeholder', [
                    'slotId' => 'google-endgame-modal-slot',
                    'headline' => 'End-of-match Google ad',
                    'copy' => 'This modal is reserved for the Google Ads unit that appears when a game finishes.',
                ])
                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn btn-neon px-4" data-bs-dismiss="modal">Close ad</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="pwa-install-modal" tabindex="-1" aria-labelledby="pwa-install-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5 mb-0" id="pwa-install-modal-title">App installeren</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Sluiten"></button>
            </div>
            <div class="modal-body small">
                <p class="mb-3">
                    De agenda werkt in je browser, maar <strong>geïnstalleerd</strong> opent hij als eigen app
                    (sneller, meldingen, icoon op je beginscherm of Dock).
                    Kies hieronder wat bij jouw apparaat past.
                </p>

                <p id="pwa-install-platform-hint" class="alert alert-secondary py-2 mb-3" role="status"></p>

                <div class="accordion" id="pwa-install-accordion">
                    <div class="accordion-item" id="pwa-install-panel-ios">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pwa-install-ios" aria-expanded="false">
                                iPhone / iPad (Safari)
                            </button>
                        </h3>
                        <div id="pwa-install-ios" class="accordion-collapse collapse" data-bs-parent="#pwa-install-accordion">
                            <div class="accordion-body">
                                <ol class="mb-0 ps-3">
                                    <li>Open deze site in <strong>Safari</strong> (niet in Chrome of in-app browser).</li>
                                    <li>Tik op <strong>Deel</strong> (vierkant met pijl omhoog).</li>
                                    <li>Kies <strong>Zet op beginscherm</strong>.</li>
                                    <li>Tik op <strong>Voeg toe</strong>.</li>
                                </ol>
                                <p class="text-muted mb-0 mt-2">Open de app daarna via het icoon op je beginscherm (niet via Safari-tabbladen).</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" id="pwa-install-panel-android">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pwa-install-android" aria-expanded="false">
                                Android (Chrome)
                            </button>
                        </h3>
                        <div id="pwa-install-android" class="accordion-collapse collapse" data-bs-parent="#pwa-install-accordion">
                            <div class="accordion-body">
                                <ol class="mb-0 ps-3">
                                    <li>Open deze site in <strong>Chrome</strong>.</li>
                                    <li>Tik op menu <strong>⋮</strong> (rechtsboven).</li>
                                    <li>Kies <strong>App installeren</strong> of <strong>Toevoegen aan startscherm</strong>.</li>
                                    <li>Bevestig met <strong>Installeren</strong>.</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" id="pwa-install-panel-chromium">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pwa-install-chromium" aria-expanded="false">
                                Laptop: Chrome, Edge of Brave
                            </button>
                        </h3>
                        <div id="pwa-install-chromium" class="accordion-collapse collapse" data-bs-parent="#pwa-install-accordion">
                            <div class="accordion-body">
                                <p class="mb-2">Gebruik een <strong>normaal browservenster</strong> (geen privé/incognito).</p>
                                <ol class="mb-2 ps-3">
                                    <li>Kijk rechts in de <strong>adresbalk</strong> naar een installatie-icoon (soms een scherm met pijl of ⊕). Niet iedere Chrome-installatie toont dat icoon meteen.</li>
                                    <li>Geen icoon? Menu <strong>⋮</strong> → <strong>App installeren</strong> of <strong>{{ $settings->event_name ?? 'TSM Agenda' }} installeren</strong>.</li>
                                    <li>Of: menu <strong>⋮</strong> → <strong>Opslaan en delen</strong> → <strong>Installeren</strong> (teksten kunnen per versie verschillen).</li>
                                </ol>
                                <p class="text-muted mb-0">Staat de optie er niet? Ververs de pagina, of wacht even en klik één keer in de agenda — Chrome toont installatie soms pas na een korte interactie.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" id="pwa-install-panel-safari-mac">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pwa-install-safari-mac" aria-expanded="false">
                                Laptop: Safari (Mac)
                            </button>
                        </h3>
                        <div id="pwa-install-safari-mac" class="accordion-collapse collapse" data-bs-parent="#pwa-install-accordion">
                            <div class="accordion-body">
                                <ol class="mb-0 ps-3">
                                    <li>Open deze site in Safari.</li>
                                    <li>Kies in de menubalk <strong>Bestand → Voeg toe aan Dock</strong>, of klik op <strong>Deel</strong> → <strong>Voeg toe aan Dock</strong>.</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item" id="pwa-install-panel-firefox">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pwa-install-firefox" aria-expanded="false">
                                Firefox (beperkt)
                            </button>
                        </h3>
                        <div id="pwa-install-firefox" class="accordion-collapse collapse" data-bs-parent="#pwa-install-accordion">
                            <div class="accordion-body">
                                <p class="mb-2">Op de laptop ondersteunt Firefox installatie beperkt. Probeer:</p>
                                <ul class="mb-0 ps-3">
                                    <li>Menu <strong>☰</strong> → <strong>Installeren</strong> (als die regel zichtbaar is), of</li>
                                    <li>dezelfde site openen in <strong>Chrome of Edge</strong> en daar installeren.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer flex-wrap gap-2">
                <button type="button" class="btn tsm-btn-green" id="pwa-install-modal-now" hidden>Nu installeren</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Sluiten</button>
            </div>
        </div>
    </div>
</div>
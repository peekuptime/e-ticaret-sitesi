<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--bg-card); border: 1px solid var(--border); border-radius: 16px;">
            <div class="modal-header" style="border-color: var(--border);">
                <h5 class="modal-title" id="qvTitle" style="font-family: var(--font-serif); color: var(--gold);"></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Kapat"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <img id="qvImage" class="img-fluid rounded" style="width: 100%; height: 350px; object-fit: cover; border-radius: 12px; border: 1px solid var(--border);">
                    </div>
                    <div class="col-md-6 d-flex flex-column">
                        <p id="qvDescription" style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.7; flex-grow: 1;"></p>

                        <div class="mb-3">
                            <span class="price" id="qvPrice" style="font-size: 1.8rem;"></span>
                        </div>

                        <div id="qvColors" class="mb-3"></div>

                        <div id="qvSizes" class="mb-3"></div>

                        <div class="mb-3">
                            <label class="form-label" style="color: var(--text-muted); font-weight: 600;">Adet</label>
                            <div class="input-group" style="max-width: 130px;">
                                <button class="btn btn-outline-gold" type="button" onclick="qvQty(-1)">−</button>
                                <input type="text" class="form-control text-center" id="qvQty" value="1" readonly style="font-weight: 600;">
                                <button class="btn btn-outline-gold" type="button" onclick="qvQty(1)">+</button>
                            </div>
                        </div>

                        <button class="btn btn-gold w-100 mt-auto" id="qvAddToCart">
                            <i class="bi bi-bag-plus"></i> Sepete Ekle
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

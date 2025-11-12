<div class="search-panel-hero">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="panel-title mb-0">Cek Tiketmu, Yuk!</h2>
        <div class="return-trip-switch">
            <div class="form-check form-switch d-flex align-items-center">
                <input class="form-check-input me-2" type="checkbox" id="returnTripSwitch" name="pulang_pergi" value="1" checked>
                <label class="form-check-label mb-0" for="returnTripSwitch"><small>Pulang-Pergi?</small></label>
            </div>
        </div>
    </div>
    <form class="row g-3 align-items-end" method="GET" action="{{ route('pilihtiket') }}">
        <div class="col-lg col-md-6">
            <label for="departureCity" class="form-label visually-hidden">Dari (Kota atau Bandara)</label>
            <input type="text" class="form-control form-control-lg" id="departureCity" name="dari" placeholder="Dari (Kota atau Bandara)" required>
        </div>
        <div class="col-auto d-none d-md-flex align-items-center">
            <i class="bi bi-arrow-left-right fs-4 interchange-icon" id="swapLocationsButton" style="cursor: pointer;"></i>
        </div>
        <div class="col-lg col-md-6">
            <label for="arrivalCity" class="form-label visually-hidden">Ke (Kota atau Bandara)</label>
            <input type="text" class="form-control form-control-lg" id="arrivalCity" name="ke" placeholder="Ke (Kota atau Bandara)" required>
        </div>
        <div class="col-lg col-md-6 mt-md-0 mt-3">
            <label for="departureDate" class="form-label visually-hidden">Tanggal Pergi</label>
            <input type="text" onfocus="(this.type='date')" onblur="(this.type='text')" class="form-control form-control-lg" id="departureDate" name="tanggal_berangkat" placeholder="Tanggal Pergi" required>
        </div>
        <div class="col-lg col-md-6 mt-md-0 mt-3" id="returnDateContainer"> {{-- ID diubah --}}
            <label for="returnDate" class="form-label visually-hidden">Tanggal Pulang</label>
            <input type="text" onfocus="(this.type='date')" onblur="(this.type='text')" class="form-control form-control-lg" id="returnDate" name="tanggal_pulang" placeholder="Tanggal Pulang">
        </div>
        <div class="col-lg-auto col-md-12 mt-md-0 mt-3">
            <label for="promoCode" class="form-label visually-hidden">Kode Promo</label>
            <input type="text" class="form-control form-control-lg" id="promoCode" name="promo" placeholder="Kode Promo">
        </div>
        <div class="col-lg-auto col-md-12 mt-lg-0 mt-3">
            <button type="submit" class="btn btn-warning btn-lg w-100">Cari <i class="bi bi-arrow-right"></i></button>
        </div>
    </form>
</div>

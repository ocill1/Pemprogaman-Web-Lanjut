<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

        <?= form_hidden('username', session()->get('username')) ?>

        <?= form_input([
            'type' => 'hidden', 
            'name' => 'total_harga', 
            'id' => 'total_harga']) ?>

        <div class="col-12">
            <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'nama',
                'id'       => 'nama',
                'class'    => 'form-control',
                'value'    => session()->get('username'),
                'readonly' => true]) ?>
        </div>
        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'alamat',
                'id'    => 'alamat',
                'class' => 'form-control']) ?>
        </div> 
        <div class="col-12"> 
            <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
            <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
        </div>
        <div class="col-12"> 
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?> 
            <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
        </div>
        <div class="col-12">
            <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'ongkir',
                'id'       => 'ongkir',
                'class'    => 'form-control',
                'readonly' => true]) ?>
        </div>
        <div class="col-12">
            <?= form_label('Kode Voucher', 'voucher_code', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'        => 'voucher_code',
                'id'          => 'voucher_code',
                'class'       => 'form-control',
                'placeholder' => 'Masukkan kode voucher (opsional)']) ?>
            <small class="text-muted">
                Tersedia: PROMO2025 (10%), PROMO2026 (15%), AKHIRTAHUN (25%)
            </small>
            <div id="voucher_status" class="mt-1"></div>
        </div>
        <div class="col-12">
            <?= form_submit(
                'submit',
                'Buat Pesanan',
                ['class' => 'btn btn-primary']) ?>
        </div>

        <?= form_close() ?> 
    </div>
    <div class="col-lg-6">
        <table class="table">
          <thead>
              <tr>
                  <th scope="col">Nama</th>
                  <th scope="col">Harga</th>
                  <th scope="col">Jumlah</th>
                  <th scope="col">Sub Total</th>
              </tr>
          </thead>
          <tbody>
              <?php 
              if (!empty($items)) :
                  foreach ($items as $index => $item) :
              ?>
                      <tr>
                          <td><?= $item['name'] ?></td>
                          <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                          <td><?= $item['qty'] ?></td>
                          <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                      </tr>
              <?php
                  endforeach;
              endif;
              ?>
              <tr>
                  <td colspan="3">Subtotal</td>
                  <td id="row_subtotal"><?= number_to_currency($total, 'IDR') ?></td>
              </tr>
              <tr id="row_diskon" style="<?= $diskonVoucher > 0 ? '' : 'display:none;' ?>" class="text-danger">
                  <td colspan="3">Diskon Voucher</td>
                  <td>-<span id="val_diskon"><?= number_to_currency($diskonVoucher, 'IDR') ?></span></td>
              </tr>
              <tr>
                  <td colspan="3">Biaya Jasa</td>
                  <td id="row_biaya_jasa"><?= number_to_currency($biayaJasa, 'IDR') ?></td>
              </tr>
              <tr id="row_free_mouse" style="<?= $freeMouse > 0 ? '' : 'display:none;' ?>" class="text-success">
                  <td colspan="3">Free Mouse</td>
                  <td>-<span id="val_free_mouse"><?= number_to_currency($freeMouse, 'IDR') ?></span></td>
              </tr>
              <tr>
                  <td colspan="3"><strong>Subtotal (+Jasa-Voucher-Free Mouse)</strong></td>
                  <td><strong id="row_subtotal_promo"><?= number_to_currency($total + $biayaJasa - $diskonVoucher - $freeMouse, 'IDR') ?></strong></td>
              </tr>
              <tr>
                  <td colspan="3"><strong>Grand Total (incl. Ongkir)</strong></td>
                  <td><strong><span id="total"><?= number_to_currency($total + $biayaJasa - $diskonVoucher - $freeMouse, 'IDR') ?></span></strong></td>
              </tr>
          </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    let ongkir = 0;
    let subtotal = <?= $total ?>;
    let biayaJasa = <?= $biayaJasa ?>;
    let diskonVoucher = <?= $diskonVoucher ?>;
    let freeMouse = <?= $freeMouse ?>;

    hitungTotal();

    function formatIDR(angka) {
        return `IDR ${Math.round(angka).toLocaleString('id-ID')}`;
    }

    function hitungTotal() {
        let subtotalPromo = subtotal + biayaJasa - diskonVoucher - freeMouse;
        let grandTotal = subtotalPromo + ongkir;

        $("#ongkir").val(ongkir);
        $("#row_biaya_jasa").text(formatIDR(biayaJasa));
        $("#row_subtotal_promo").text(formatIDR(subtotalPromo));
        $("#total").text(formatIDR(grandTotal));
        $("#total_harga").val(grandTotal);

        if (diskonVoucher > 0) {
            $("#row_diskon").show();
            $("#val_diskon").text(formatIDR(diskonVoucher));
        } else {
            $("#row_diskon").hide();
        }

        if (freeMouse > 0) {
            $("#row_free_mouse").show();
            $("#val_free_mouse").text(formatIDR(freeMouse));
        } else {
            $("#row_free_mouse").hide();
        }
    }

    // Debounce sederhana supaya tidak spam request saat mengetik
    let voucherTimeout = null;
    $("#voucher_code").on('input', function() {
        let kode = $(this).val();

        clearTimeout(voucherTimeout);
        voucherTimeout = setTimeout(function() {
            if (kode.trim() === '') {
                diskonVoucher = 0;
                $("#voucher_status").html('');
                hitungTotal();
                return;
            }

            $.ajax({
                url: "<?= site_url('ajax/promo-preview') ?>",
                method: "POST",
                dataType: "json",
                data: { voucher_code: kode },
                success: function(res) {
                    diskonVoucher = res.diskon_voucher;
                    biayaJasa = res.biaya_jasa;
                    freeMouse = res.free_mouse;

                    if (res.voucher_valid) {
                        $("#voucher_status").html('<small class="text-success">Voucher valid ✔</small>');
                    } else {
                        $("#voucher_status").html('<small class="text-danger">Kode voucher tidak valid</small>');
                    }

                    hitungTotal();
                }
            });
        }, 400); // tunggu 400ms setelah user berhenti mengetik
    });

	$('#kelurahan').select2({
	    placeholder: 'Cari daerah tujuan',
	    minimumInputLength: 3, 
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return {
                    q: params.term
                };
            },
            processResults: function(data) {
                return data;
            },
            cache: true
        }
	});

    $("#kelurahan").on('change', function () {
    let id_kelurahan = $(this).val();

    $("#layanan").empty();
    ongkir = 0;
    hitungTotal(); 

    $.ajax({
    url: "<?= site_url('ajax/costs') ?>", 
    dataType: "json",
    data: {
        destination: id_kelurahan
            },
            success: function (data) { 
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });
            }
        });
    });
    $("#layanan").on('change', function() {
    ongkir = parseInt($(this).val());
    hitungTotal();
    }); 
});
</script>
<?= $this->endSection() ?>
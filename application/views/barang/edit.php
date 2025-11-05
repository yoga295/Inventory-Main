
<div class="container pt-5">
    <h3><?= $title ?></h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb ">
            <li class="breadcrumb-item"><a>Barang</a></li>
            <li class="breadcrumb-item "><a href="<?= base_url('barang'); ?>">List Data</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <?php
                    //create form
                    $attributes = array('id' => 'FrmEditBarang', 'method' => "post", "autocomplete" => "off");
                    echo form_open('', $attributes);
                    ?>
                    <div class="form-group row">
                        <label for="Nama" class="col-sm-2 col-form-label">Nama</label>
                        <div class="col-sm-10">
                            <input type="hidden" class="form-control" id="id" name="id" value=" <?= $data_barang->id; ?>">
                            <input type="text" class="form-control" id="nama" name="nama" value=" <?= $data_barang->nama; ?>">
                            <small class="text-danger">
                                <?php echo form_error('Nama') ?>
                            </small>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="NoHp" class="col-sm-2 col-form-label">Qty</label>
                        <div class="col-sm-5">
                            <input type="text" class="form-control" id="qty" name="qty" value="<?= $data_barang->qty; ?>">
                            <small class="text-danger">
                                <?php echo form_error('Qty') ?>
                            </small>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="TanggalMasuk" class="col-sm-2 col-form-label">Tanggal Masuk</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" value="<?= $data_barang->Alamat; ?>">
                            <small class="text-danger">
                                <?php echo form_error('Tanggal_masuk') ?>
                            </small>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="NoHp" class="col-sm-2 col-form-label">Id Supplier</label>
                        <div class="col-sm-5">
                            <input type="text" class="form-control" id="id_supplier" name="id_supplier" value="<?= $data_barang->id_supplier; ?>">
                            <small class="text-danger">
                                <?php echo form_error('Id_supplier') ?>
                            </small>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-sm-10 offset-md-2">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a class="btn btn-secondary" href="javascript:history.back()">Kembali</a>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
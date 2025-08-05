<!-- page content -->
<div class="right_col" role="main">
    <div class="">
        <div class="clearfix"></div>

        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Informasi Ruang Meeting</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="container">
                            <div class="row">
                                <div class="col-sm-4">
                                    Unit
                                    <div class="form-group">
                                        <div class="input-group">
                                            <select class="form-control" name="unit" id="unit">
                                                <option>Pilih Unit</option>
                                                <?php foreach ($unit as $key) { ?>
                                                    <option value="<?= $key['code_unit'] ?>"> <?= $key['name_unit'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    Pilih Ruangan Meeting
                                    <div class="form-group">
                                        <div class="input-group">
                                            <select class="form-control" name="room" id="room">
                                                <option>Pilih Ruang Meeting</option>
                                                <?php foreach ($roomMeeting as $key) { ?>
                                                    <option value="<?= $key['id_room'] ?>"> <?= $key['name_room'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    Kapasitas Ruangan
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="text" class="form-control" readonly="readonly" name="kapasitas" id="kapasitas" placeholder="Kapasitas Ruangan">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="x_content">
                        <br>
                        <div class="x_title">
                            <h2>Informasi Ruang Meeting</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <div class="container">
                                <div class="row">
                                    <div class="col-sm-4">
                                        Tanggal Rapat<span class="required" style="color: red;">*</span>
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input class="form-control" id="settlement_date" name="settlement_date" type="date" min="<?= date('Y-m-d') ?>" required />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        Pilihan Waktu Mulai
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input class="form-control" id="start_time" name="start_time" type="time" min="07:00" max="18:00" placeholder="Pilih Waktu Mulai" required />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        Pilihan Waktu Selesai
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input class="form-control" id="end_time" name="end_time" type="time" min="07:00" max="18:00" placeholder="Pilih Waktu Selesai" required />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        Jumlah Peserta
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input type="number" class="form-control" name="peserta" id="peserta" placeholder="Masukan Jumlah Peserta">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        Jumlah Konsumsi
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="col-md-9 col-sm-9 ">
                                                    <div class="checkbox">
                                                        <label>
                                                            <input type="checkbox" name="konsumsi1" id="konsumsi1" value="Snack Siang">Snack Siang
                                                        </label>
                                                    </div>
                                                    <div class="checkbox">
                                                        <label>
                                                            <input type="checkbox" name="konsumsi2" id="konsumsi2" value="Makan Siang">Makan Siang
                                                        </label>
                                                    </div>
                                                    <div class="checkbox">
                                                        <label>
                                                            <input type="checkbox" name="konsumsi3" id="konsumsi3" value="Snack Sore">Snack Sore
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-4">
                                        Nominal Konsumsi
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input type="number" class="form-control" name="peserta" id="peserta" placeholder="Masukan Jumlah Peserta">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="actionBar">
                        <button type="button" class="btn btn-custom-cancel">Cancel</button>
                        <button class="btn btn-custom-save" type="submit">Simpan</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $.ajax({
        url: '<?= base_url('auth/getPeserta') ?>',
        type: 'POST',
        dataType: 'json',
        data: {
            room: $('#room').val()
        },
        success: function(data) {

        }
    });
</script>
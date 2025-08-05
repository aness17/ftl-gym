        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title" style="display: flex; align-items: center; justify-content: space-between;">
              <div class="title_left" style="display: flex; align-items: center; gap: 12px;">
                <button
                  onclick="window.history.back()"
                  style="
                    background: #4A8394;
                    border: none;
                    border-radius: 8px;
                    width: 40px;
                    height: 40px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
                    cursor: pointer;
                    transition: background 0.2s;
                    color: #fff;
                    font-size: 18px;
                  "
                  onmouseover="this.style.background='#417080'"
                  onmouseout="this.style.background='#5a8d9b'"
                  title="Kembali">
                  <i class="fa fa-chevron-left"></i>
                </button>
                <div>
                  <div style="font-weight:600;font-size:17px;">Ruang Meeting</div>
                  <div style="font-size:13px;color:#888;">Ruang Meeting</div>
                </div>
              </div>
              <div class="title_right" style="display: flex; justify-content: flex-end; align-items: center;">
                <button
                  onclick="window.location.href='<?= base_url('auth/bookRoom') ?>'"
                  type="button"
                  class="btn"
                  style="
                    background: #4A8394;
                    color: #fff;
                    border-radius: 8px;
                    font-size: 15px;
                    font-weight: 500;
                    padding: 8px 20px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    border: none;
                    transition: background 0.2s;
                  "
                  onmouseover="this.style.background='#3572a5'"
                  onmouseout="this.style.background='#4b8bbe'">
                  <i class="fa fa-plus"></i> Pesan Ruangan
                </button>
              </div>
            </div>
            <div class="clearfix"></div>

            <div class="col-md-12 col-sm-12 ">
              <div class="x_panel">
                <div class="x_content">
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="card-box table-responsive">
                        <table id="datatable-keytable" class="table table-striped table-bordered" style="width:100%">
                          <thead>
                            <tr>
                              <th>UNIT</th>
                              <th>RUANG MEETING</th>
                              <th>KAPASITAS</th>
                              <th>TANGGAL RAPAT</th>
                              <th>WAKTU</th>
                              <th>JUMLAH PESERTA</th>
                              <th>JENIS KONSUMSi</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td>Tiger Nixon</td>
                              <td>System Architect</td>
                              <td>Edinburgh</td>
                              <td>61</td>
                              <td>2011/04/25</td>
                              <td>$320,800</td>
                              <td>$320,800</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- /page content -->
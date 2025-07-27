<div class="page-wrapper">
      <!-- Page header -->
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <h2 class="page-title">
                Kategori
              </h2>
              <div class="page-pretitle mt-2">
                Daftar Kategori
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Page body -->
      <div class="page-body">
        <div class="container-xl">
          <div class="row row-cards">

            <div class="col-12 d-flex justify-content-between align-items-center mb-3 flex-wrap">
              <div><input type="text" style="width: 200px;" id="si-name-input" class="form-control font-weight-medium text-wrap" placeholder="Nama" name="si-category"/></div>
              <div><input type="text" style="width: 200px;" id="si-desc-input" class="form-control font-weight-medium text-wrap" placeholder="Deskripsi" name="si-desc"/></div>
              <div><button id="si-create-btn" class="btn btn-success">Tambah</button></div>
            </div>

            <div class="col-12">
              <div class="card">
                <div class="pb-8 table-responsive">
                  <table class="table table-vcenter text-nowrap card-table">
                    <thead>
                      <tr>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th class="w-1">Pilihan</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php if(isset($model["categories"])): ?>
                      <?php foreach ($model["categories"] as $category) : ?>
                        <tr>
                          <td data-label="Title">
                            <input type="text" style="width: 200px;" class="form-control font-weight-medium text-wrap" name="category" value="<?= $category["name"]; ?>" />
                          </td>
                          <td data-label="Title">
                              <input type="text" style="width: 200px;" class="form-control font-weight-medium text-wrap" name="desc" value="<?= $category["desc"]; ?>" />
                          </td>
                          <td>
                            <input type="hidden" class="form-control font-weight-medium text-wrap" name="category-id" value="<?= $category["id"]; ?>" />
                            <button onclick="clickUbah(event)" class="si-update-btn btn btn-primary">Ubah</button>
                          </td>
                        </tr> 
                      <?php endforeach; ?>
                    <?php endif; ?>
                      
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <?php if (isset($model["error"])) : ?>
                <div class="mx-auto alert alert-danger" role="alert">
                    <?= $model["error"] ; ?>
                </div>
            <?php endif; ?>
            
          </div>
        </div>
      </div>
      <footer class="footer footer-transparent d-print-none">
        <div class="container-xl">
          <div class="row text-center align-items-center flex-row-reverse">
            <div class="col-lg-auto ms-lg-auto">
              <ul class="list-inline list-inline-dots mb-0">
                <li class="list-inline-item">
                  <a href="https://tabler.io/docs" target="_blank" class="link-secondary" rel="noopener">
                   <span style="height:25px;" class="social social-app-facebook"></span>
                  </a>
                </li>
                <li class="list-inline-item">
                  <a href="./license.html" class="link-secondary">
                   <span style="height:25px;" class="social social-app-instagram"></span>
                  </a>
                </li>
                <li class="list-inline-item">
                  <a href="https://github.com/tabler/tabler" target="_blank" class="link-secondary" rel="noopener">
                   <span style="height:25px;" class="social social-app-github"></span>
                  </a>
                </li>
                <!-- <li class="list-inline-item">
                  <a href="https://github.com/sponsors/codecalm" target="_blank" class="link-secondary" rel="noopener">
                    riofernando.my.id
                  </a>
                </li> -->
              </ul>
            </div>
            <div class="col-12 col-lg-auto mt-3 mt-lg-0">
              <ul class="list-inline list-inline-dots mb-0">
                <li class="list-inline-item">
                  Copyright &copy; <?= date('Y'); ?>
                  <a href="<?= $baseUrl; ?>" class="link-secondary">RFBlog</a>.
                  All rights reserved.
                </li>
              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </div>
  
 


  <!-- Libs JS -->
  <!-- Tabler Core -->
  <script src="/assets/js/tabler.min.js?1692870487" defer></script>
  <script src="/assets/js/demo.min.js?1692870487" defer></script>
  <script src="/assets/alertify/alertify.min.js"></script>

  <script>
            const baseUrl = <?= json_encode($baseUrl); ?>;

            alertify.set('notifier','position', 'top-center');

            async function createCategory(request) {
              const formData = new FormData();
              formData.append("name", request.name);
              formData.append("desc", request.desc);

              try {
                const response = await fetch(`${baseUrl}/api/category/create`, {
                  method: "POST",
                  body: formData
                });

                const data = await response.json();

                if (response.ok) {
                  alertify.success(data.message);
                  setTimeout(() => { window.location.reload(); }, 1000);
                } else if (response.status === 400) {
                  alertify.error(data.message);
                } else if (response.status === 500) {
                  alertify.error("Terjadi kesalahan server (500)");
                } else {
                  alertify.error("Terjadi kesalahan (" + response.status + ")");
                }
              } catch (error) {
                alertify.error("Gagal terhubung ke server");
              }
            }

            async function updateCategory(request) {
              const formData = new FormData();
              formData.append("category_id", request.categoryId);
              formData.append("name", request.name);
              formData.append("desc", request.desc);

              try {
                const response = await fetch(`${baseUrl}/api/category/update`, {
                  method: "POST",
                  body: formData
                });

                const data = await response.json();

                if (response.ok) {
                  alertify.success(data.message);
                  setTimeout(() => { window.location.reload(); }, 1000);
                } else if (response.status === 400) {
                  alertify.error(data.message);
                } else if (response.status === 500) {
                  alertify.error("Terjadi kesalahan server (500)");
                } else {
                  alertify.error("Terjadi kesalahan (" + response.status + ")");
                }
              } catch (error) {
                alertify.error("Gagal terhubung ke server");
              }
            }

            document.getElementById("si-create-btn").addEventListener("click", function() {
              const name = document.getElementById("si-name-input").value;
              const desc = document.getElementById("si-desc-input").value;

              if (!validateInput({name, desc})) {
                return;
              }

              createCategory({ name, desc });
            });

            function clickUbah(e){
              console.log("clicked");
              
              const categoryId = e.target.parentElement.querySelector('input[name="category-id"]').value;
              const name = e.target.parentElement.parentElement.querySelector('input[name="category"]').value;
              const desc = e.target.parentElement.parentElement.querySelector('input[name="desc"]').value;

              if (!validateInput({name, desc})) {
                return;
              }

              updateCategory({ categoryId, name, desc });
            }

            function validateInput(inputs) {
              const { name, desc } = inputs;

              if (!name || name.trim() === "" || !desc || desc.trim() === "") {
                alertify.error("Input tidak boleh kosong");
                return false;
              }
              if (name.length < 3 || desc.length < 6) {
                alertify.error("Input tidak memenuhi minimal karakter");
                return false;
              }
              if (/\s/.test(name)) {
                alertify.error("nama tidak boleh mengandung spasi");
                return false;
              }
              return true;
            }
  </script>
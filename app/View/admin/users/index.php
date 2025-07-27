    <div class="page-wrapper">
      <!-- Page header -->
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <h2 class="page-title">
                Daftar User
              </h2>
              <div class="page-pretitle mt-2">
                Daftar semua user yang terdaftar di RFBlog
              </div>
            </div>
            <!-- Page title actions -->
            
          </div>
        </div>
      </div>
      <!-- Page body -->
      <div class="page-body">
        <div class="container-xl">
          <div class="row row-cards">

            <div class="col-12">
              <div class="card">
                <div class="pb-8 table-responsive">
                  <table class="table table-vcenter text-nowrap card-table">
                    <thead>
                      <tr>
                        <th>Avatar</th>
                        <th>Nama</th>
                        <th>Role</th>
                        <th class="w-1"></th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php if(isset($model["users"])): ?>
                      <?php foreach ($model["users"] as $user) : ?>
                        <tr>
                          <td data-label="Avatar">
                            <div class="d-flex py-1 align-items-center">
                              <span class="avatar me-2" style="background-image: url(/assets/image/avatar/<?= $user["avatar"]; ?>)"></span>
                            </div>
                          </td>
                          <td data-label="Name">
                            <div class="font-weight-medium text-wrap" style="width: 200px;">
                              <?= $user["name"]; ?>
                            </div>
                          </td>
                          <td class="text-secondary" data-label="Role">
                            <?= $user["role"]; ?>
                          </td>
                          <td>
                            <div class="dropdown">
                              <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Pilihan
                              </button>
                              <ul class="dropdown-menu">
                                <li><button class="dropdown-item" style="color:red;" onclick="clickDelete(<?= $user["id"]; ?>)">Hapus</button></li>
                              </ul>
                            </div>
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
            
            <div class="col-12">
                <div class="card">
                  <div class="card-body col-5 mx-auto">
                    <ul class="pagination">
                      <!-- if page > 1 -->
                      <?php if($model["page"] > 1): ?>
                        <li class="page-item">
                          <a class="page-link" href="/admin/management/users/page/<?= $model["page"] - 1; ?> " tabindex="-1" aria-disabled="true"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg></a>
                        </li>
                        <li class="page-item"><a class="page-link" href="/admin/management/users/page/<?= $model["page"] - 1; ?> "><?= $model["page"] - 1; ?></a></li>
                      <?php else: ?>
                        <li class="page-item disabled">
                          <a class="page-link" href="/admin/management/users/page/<?= $model["page"] - 1; ?> " tabindex="-1" aria-disabled="true"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg></a>
                        </li>
                      <?php endif; ?>
                     
                      <li class="page-item active"><a class="page-link" href="/admin/management/users/page/<?= $model["page"]; ?> "><?= $model["page"]; ?></a></li>
                     
                      <!-- if page < totalpages -->
                      <?php if($model["page"] < $model["totalpages"]): ?>
                        <li class="page-item"><a class="page-link" href="/admin/management/users/page/<?= $model["page"] + 1; ?> "><?= $model["page"] + 1; ?></a></li>
                        <li class="page-item">
                          <a class="page-link" href="/admin/management/users/page/<?= $model["page"] + 1; ?> "><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg></a>
                        </li>
                      <?php else: ?>
                        <li class="page-item disabled">
                          <a class="page-link" href="/admin/management/users/page/<?= $model["page"] + 1; ?> "><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg></a>
                        </li>
                      <?php endif; ?>
                      
                    </ul>
                  </div>
                </div>
              </div>
            
          </div>
        </div>
      </div>

      <!-- modal delete user -->
      <div class="rf-alert modal" id="rf-delete-alert">
        <div class="modal-dialog modal-sm col-8" role="document">
          <div class="modal-content">
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 9v2m0 4v.01" />
                <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" />
              </svg>
              <h3>Hapus User?</h3>
              <div class="text-secondary">User akan terhapus permanen! Semua data user akan terhapus dan tidak dapat dikembalikan.</div>
            </div>
            <div class="modal-footer">
              <div class="w-100">
                <div class="row">
                  <div class="col">
                    <button href="#" id="delete-cancel" class="btn w-100" >
                      Batal
                    </button>
                  </div>
                  <div class="col">
                    <button href="#" id="delete-confirm" class="btn btn-danger w-100" >
                      Hapus
                    </button>
                  </div>
                </div>
              </div>
            </div>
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

  <script type="text/javascript" charset="utf-8">
             
            const baseUrl = <?= json_encode($baseUrl); ?>;
            
            alertify.set('notifier','position', 'top-center');        
            
            async function deleteUser(request) {
              const formData = new FormData();
              formData.append("user_id", request.userId);

              try {
                const response = await fetch(`${baseUrl}/api/user/delete`, {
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
  

            document.addEventListener("DOMContentLoaded", function () {
                let alert = document.getElementById("rf-delete-alert");

                alert.addEventListener("click", function (event) {
                    if (event.target.id === "delete-confirm") {
                        deleteUser({userId: alert.dataset.id});
                        alert.style.display = "none";
                    }
                    if (event.target.id === "delete-cancel") {
                        alert.style.display = "none";
                    }
                });
            });

            function clickDelete(id) {
                console.log(id);
                
                let alert = document.getElementById("rf-delete-alert");
                alert.dataset.id = id;
                alert.style.display = "block";
            }
            
          
  </script>

</body>

</html>
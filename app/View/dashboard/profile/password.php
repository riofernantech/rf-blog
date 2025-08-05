   <div class="page-wrapper">
      <!-- Page body -->
      <div class="page-body">
        <div class="container-xl">
          <div class="row row-deck row-cards">

            <!-- v1 -->
            <div class="col-md-6 mx-auto">
              <form class="card" method="post" action="/" autocomplete="off">
                <div class="card-header">
                  <h3 class="card-title">Ubah Password</h3>
                </div>
                <div class="card-body">

                  <div class="mb-3">
                    <label class="form-label required">Password</label>
                    <div class="input-group input-group-flat">
                      <input id="old-password" type="password" class="form-control" placeholder="Password kamu saat ini" required />
                        <span class="input-group-text">
                          <a href="#" class="link-secondary rf-show-password" title="Show password" data-bs-toggle="tooltip">
                             <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="icon"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                stroke-width="2"
                                stroke="currentColor"
                                fill="none"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    stroke="none"
                                    d="M0 0h24v24H0z"
                                    fill="none"
                                />
                                <path
                                    d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"
                                />
                                <path
                                    d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"
                                />
                              </svg>
                            </a>
                        </span>
                    </div>
                  </div>

                  <div class="mb-3">
                    <label class="form-label required">Password Baru</label>
                    <div>
                      <input id="new-password" type="password" class="form-control" placeholder="Password baru kamu"  autocomplete="off" required>
                      <small class="form-hint">
                        Buat password baru mu dengan kuat
                      </small>
                    </div>
                  </div>

                </div>
                <div class="card-footer text-end">
                  <a href="<?= $baseUrl; ?>/dashboard/profile/edit" class="btn">Batal</a>
                  <button id="submit" type="submit" class="btn btn-primary">Simpan</button>
                </div>

              </form>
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
                  <a href="https://www.facebook.com/profile.php?id=100018635116359&mibextid=ZbWKwL" target="_blank" class="link-secondary" rel="noopener">
                   <span style="height:25px;" class="social social-app-facebook"></span>
                  </a>
                </li>
                <li class="list-inline-item">
                  <a href="https://www.instagram.com/rio.fernand0/" class="link-secondary">
                   <span style="height:25px;" class="social social-app-instagram"></span>
                  </a>
                </li>
                <li class="list-inline-item">
                  <a href="https://github.com/riofernantech" target="_blank" class="link-secondary" rel="noopener">
                   <span style="height:25px;" class="social social-app-github"></span>
                  </a>
                </li>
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

  <!-- Tabler Core -->
  <script src="<?= $baseUrl; ?>/assets/js/tabler.min.js" defer></script>
  <script src="<?= $baseUrl; ?>/assets/js/demo.min.js" defer></script>
  <script src="<?= $baseUrl; ?>/assets/alertify/alertify.min.js"></script>

  <script type="text/javascript" charset="utf-8">
            const baseUrl = <?= json_encode($baseUrl); ?>;
            alertify.set('notifier','position', 'top-center');

            async function updatePassword(request) {

              const formData = new FormData();
              formData.append("old_password", request.oldPassword);
              formData.append("new_password", request.newPassword);

              try {
                const response = await fetch(`${baseUrl}/api/user/updatepassword`, {
                  method: "POST",
                  body: formData
                });

                const data = await response.json();

                if (response.status === 200) {
                  alertify.success(data.message);
                  setTimeout(() => { window.location.reload(); }, 1000)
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

            function getAllValues() {
                return {
                    oldPassword: document.getElementById("old-password").value,
                    newPassword: document.getElementById("new-password").value
                }
            }

            document.getElementById("submit").addEventListener("click", async (e) => {
                e.preventDefault();
                try {
                  const params = await getAllValues();
                  await updatePassword(params);
                } catch (error) {
                  alertify.error(error.message);
                  return;
                }
            });

            document.querySelector('.rf-show-password').addEventListener('click', function (e) {
                e.preventDefault();
                const oldPassword = document.getElementById('old-password');
                const newPassword = document.getElementById('new-password');
                if (oldPassword.type === 'password') {
                    oldPassword.type = 'text';
                    newPassword.type = 'text';
                  } else {
                    oldPassword.type = 'password';
                    newPassword.type = 'password';
                }
            });
            
          
  </script>

</body>

</html>
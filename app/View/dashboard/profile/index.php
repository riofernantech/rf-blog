    <div class="page-wrapper">
      <!-- Page header -->
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <!-- Page pre-title -->
              <div class="page-pretitle">
                Overview
              </div>
              <h2 class="page-title">
                Profile
              </h2>
            </div>
            <!-- Page title actions -->

          </div>
        </div>
      </div>
      <!-- Page body -->
      <div class="page-body">
        <div class="container-xl">
          <div class="card">
            <div class="row g-0">
              <div class="mx-auto col-12 col-md-9 d-flex flex-column">
                <div class="card-body">
                  <h2 class="mb-4">Akun Saya</h2>
                  <h3 class="card-title">Profile Details</h3>
                  <div class="row align-items-center">
                    <div class="col-auto">
                      <span class="avatar avatar-xl">
                          <img id="preview" src="<?= $baseUrl; ?>/assets/image/avatar/<?= $model["user"]->getAvatar(); ?>" width="100%" height="100%">
                      </span>
                    </div>
                    <div class="col-auto">
                      <label for="input-avatar" class="btn">
                        Ubah avatar
                      </label>
                      <input id="input-avatar" class="d-none" type="file" name="avatar">
                    </div>
                  </div>
                  <h3 class="card-title mt-4">Nama</h3>
                  <p class="card-subtitle">Kamu bisa ubah nama kamu</p>
                  <div class="row g-3">
                    <div class="col-md-5">
                      <input id="username" type="text" class="form-control" value="<?= $model["user"]->getName(); ?>">
                    </div>

                    <h3 class="card-title mt-4">Password</h3>
                    <p class="card-subtitle">Jika kamu ingin ubah password, Kamu bisa dengan klik tombol ubah password
                      di bawah</p>
                    <div>
                      <a href="<?= $baseUrl; ?>/dashboard/profile/editpassword" class="btn">
                        Ubah Password
                      </a>
                    </div>
                  </div>
                  <div class="card-footer bg-transparent mt-auto">
                    <div class="btn-list justify-content-end">
                      <button id="submit" type="submit" class="btn btn-primary">Simpan</button>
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

            let avatarInput = document.getElementById("input-avatar");
            let avatarPreview = document.getElementById("preview");
            
            alertify.set('notifier','position', 'top-center');
            
            avatarInput.onchange = evt => { 
              const [file] = avatarInput.files;
              if (file) { avatarPreview.src = URL.createObjectURL(file) }
            }

            async function updateProfile(request) {
              const formData = new FormData();
              formData.append("name", request.name);
              formData.append("avatar", request.avatar);

              try {
                const response = await fetch(`${baseUrl}/api/user/update`, {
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
                const avatarValue = document.getElementById("input-avatar");
                const nameValue = document.getElementById("username").value;
                return {
                    name: nameValue,
                    avatar: avatarValue.files[0]
                }
            }

            document.getElementById("submit").addEventListener("click", async () => {
                try {
                  const params = await getAllValues();
                  await updateProfile(params);
                } catch (error) {
                  alertify.error(error.message);
                  return;
                }
            });
            
          
        </script>

</body>

</html>
        <div class="page page-center">
            <div class="container container-tight py-4">
                <div class="text-center mb-4">
                  <div style="font-size:25px; font-weight:bold;"><span style="color:#4f7ccf;">RF</span>BlOG</div>
                </div>
                <div class="card card-md">
                    <div class="card-body">
                        <h2 class="h2 text-center mb-4">
                            Buat Akun
                        </h2>
                        <form id="form" action="./" method="post" autocomplete="off" >
                            <div class="mb-3">
                                <div class="col-auto">
                                  <span class="avatar avatar-xl">
                                    <img id="preview" src="<?= $baseUrl; ?>/assets/image/avatar/default.png" alt="avatar" width="100%" height="100%">
                                  </span>
                                </div>
                                <label class="form-label">Avatar</label>
                                <input id="avatar" type="file" class="form-control" autocomplete="off"/>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input id="username" type="text" class="form-control" placeholder="nama mu" autocomplete="off" required/>
                            </div>
                            <div class="mb-2">
                                <label class="form-label"> Password <span class="form-label-description"> <a href="./forgot-password.html">Lupa password</a> </span> </label>
                                <div class="input-group input-group-flat">
                                    <input id="password" type="password" class="form-control" placeholder="Your password" autocomplete="off" required/>
                                    <span class="input-group-text">
                                        <a href="#" class="link-secondary rf-show-password" title="Show password" data-bs-toggle="tooltip"><!-- Download SVG icon from http://tabler-icons.io/i/eye -->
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
                                                stroke-linejoin="round"
                                            >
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
                            <div class="mb-2">
                                <label class="form-label">Confirm Password </label>
                                <div class="input-group input-group-flat">
                                    <input id="confirm-password" type="password" class="form-control" placeholder="Your password" autocomplete="off" required/>
                                </div>
                            </div>
                            <div class="form-footer">
                                <button type="submit" class="btn btn-primary w-100" > Register </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="text-center text-secondary mt-3">
                    Sudah punya akun?
                    <a href="<?= $baseUrl; ?>/user/login" tabindex="-1">Masuk</a>
                </div>
            </div>
        </div>

        <!-- Libs JS -->
        <script src="<?= $baseUrl; ?>/assets/js/tabler.min.js" defer></script>
        <script src="<?= $baseUrl; ?>/assets/alertify/alertify.min.js"></script>
        <script type="text/javascript" charset="utf-8">
            const baseUrl = <?= json_encode($baseUrl); ?>;
            
            let avatarInput = document.getElementById("avatar");
            let avatarPreview = document.getElementById("preview");
            
            alertify.set('notifier','position', 'top-center');
            
            avatarInput.onchange = evt => { 
              const [file] = avatarInput.files;
              if (file) { avatarPreview.src = URL.createObjectURL(file) }
            }

            async function register(request) {
                const formData = new FormData();
                formData.append("avatar", request.avatar);
                formData.append("name", request.name);
                formData.append("password", request.password);
                formData.append("confirm_password", request.confirmPassword);

              try {
                const response = await fetch(`${baseUrl}/api/user/register`, {
                  method: "POST",
                  body: formData
                });

                const data = await response.json();

                if (response.ok) {
                  alertify.success('Silahkan Login');
                  alertify.success(data.message);
                  setTimeout(() => { window.location.href = `${baseUrl}/user/login`; }, 3000);
                } else if (response.status === 400) {
                  alertify.error(data.message);
                } else if (response.status === 500) {
                  alertify.error("Terjadi kesalahan server (500)");
                } else {
                  alertify.error("Terjadi kesalahan (" + response.status + ")");
                }
              } catch (error) {
                alertify.error("Gagal terhubung ke server" + error.message);
              }
            }

            document.getElementById("form").addEventListener("submit", function (event) {
                event.preventDefault();
                const avatarValue = document.getElementById("avatar");
                const nameValue = document.getElementById("username").value;
                const passwordValue = document.getElementById("password").value;
                const confirmPasswordValue = document.getElementById("confirm-password").value;
                register({
                    avatar: avatarValue.files[0],
                    name: nameValue,
                    password: passwordValue,
                    confirmPassword: confirmPasswordValue
                });
            });

            document.querySelector('.rf-show-password').addEventListener('click', function (e) {
                e.preventDefault();
                const passwordField = document.getElementById('password');
                const confirmPasswordField = document.getElementById('confirm-password');
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    confirmPasswordField.type = 'text';
                } else {
                    passwordField.type = 'password';
                    confirmPasswordField.type = 'password';
                }
            });
        </script>
    </body>
</html>

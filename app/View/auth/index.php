        <div class="page page-center">
            <div class="container container-tight py-4">
                <div class="text-center mb-4">
                    <div style="font-size:26px; font-weight:bold; font-family: Gill Sans, Gill Sans MT, Calibri, Trebuchet MS, sans-serif;"><span style="color:#4f7ccf;">RF</span>Blog</div>
                </div>
                <div class="card card-md">
                    <div class="card-body">
                        <div class="row">
                          <div class="border-0 avatar avatar-xl mx-auto">
                            <img src="<?= $baseUrl; ?>/assets/image/avatar/login.gif" width="100">
                          </div>
                        </div>
                        <h2 class="h2 text-center mb-4">
                            Login ke Akun
                        </h2>
                        <form id="form" action="./" method="post" autocomplete="off">
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input id="username" type="text" class="form-control" placeholder="nama mu" autocomplete="off" required />
                            </div>
                            <div class="mb-2">
                                <label class="form-label">
                                    Password
                                    <span class="form-label-description">
                                        <a href="https://wa.me/6289520316261"
                                            >Lupa password</a
                                        >
                                    </span>
                                </label>
                                <div class="input-group input-group-flat">
                                    <input id="password" type="password" class="form-control" placeholder="Password mu" required />
                                    <span class="input-group-text">
                                        <a href="#" class="link-secondary rf-show-password" title="Show password" data-bs-toggle="tooltip"
                                            ><!-- Download SVG icon from http://tabler-icons.io/i/eye -->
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
                            <div class="form-footer">
                                <button
                                    type="submit"
                                    class="btn btn-primary w-100"
                                >
                                    Sign in
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="text-center text-secondary mt-3">
                    Belum punya akun?
                    <a href="<?= $baseUrl; ?>/user/register" tabindex="-1">Daftar</a>
                </div>
            </div>
        </div>

        <!-- Libs JS -->
        <script src="<?= $baseUrl; ?>/assets/js/tabler.min.js" defer></script>
        <script src="<?= $baseUrl; ?>/assets/alertify/alertify.min.js"></script>
        <script type="text/javascript" charset="utf-8">
            const baseUrl = <?= json_encode($baseUrl); ?>;
            alertify.set('notifier','position', 'top-center');
            
            async function login(request) {
              const formData = new FormData();
              formData.append("name", request.name);
              formData.append("password", request.password);

              try {
                const response = await fetch(`${baseUrl}/api/user/login`, {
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

            document.getElementById("form").addEventListener("submit", function (event) {
                event.preventDefault();
                let nameValue = document.getElementById("username").value;
                let passwordValue = document.getElementById("password").value;
                login({
                    name: nameValue,
                    password: passwordValue
                });
            });

            document.querySelector('.rf-show-password').addEventListener('click', function (e) {
                e.preventDefault();
                const passwordField = document.getElementById('password');
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                } else {
                    passwordField.type = 'password';
                }
            });
        </script>
    </body>
</html>

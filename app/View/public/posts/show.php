    <div class="page-wrapper mt-3">
      <!-- Page body -->
      <div class="content">
        <div class="container-xl">
          <div class="row row-cards">
            <div class="col-lg-8 col-md-9 mx-auto">
              <div class="card mb-2">
                <div class="card-body">
                  <ol class="breadcrumb breadcrumb-arrows" aria-label="breadcrumbs">
                    <li class="breadcrumb-item">
                      <a href="<?= $baseUrl; ?>/" class="link-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                          stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                          stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                          <polyline points="5 12 3 12 12 3 21 12 19 12" />
                          <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                          <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                        </svg>
                        Home
                      </a>
                    </li>
                    <li class="breadcrumb-item">
                      <a href="<?= $baseUrl; ?>/category/<?= $model["post"]["category_name"]; ?>" class="link-secondary">
                        <?= $model["post"]["category_name"]; ?>
                      </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                      <?= $model["post"]["title"]; ?>
                    </li>
                  </ol>
                </div>
              </div>
              <div class="card mb-3">
                <div class="card-body">

                  <?php if ($model["post"]["is_published"] == 0) : ?>
                    <div class="d-flex justify-content-end mb-3">
                      <div>
                        <label class="form-label">
                          Private
                          <span
                            class="form-help"
                            data-bs-toggle="popover"
                            data-bs-placement="top"
                            data-bs-html="true"
                            data-bs-content="<p>Postingan ini tidak dipublikasi, hanya kamu yang dapat melihat</p>"
                            >?</span
                          >
                        </label>
                      </div>
                    </div>
                  <?php endif; ?>


                  <?php if ($model["post"]["updated_at"] != $model["post"]["created_at"]) : ?>

                    <span class="badge bg-pink-lt mb-1">
                      <svg style="height: 12px" xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M11 3l9 9a1.5 1.5 0 0 1 0 2l-6 6a1.5 1.5 0 0 1 -2 0l-9 -9v-4a4 4 0 0 1 4 -4h4" />
                        <circle cx="9" cy="9" r="2" />
                      </svg>
                      <?= "Diupdate " . date("d M Y", strtotime($model["post"]["updated_at"])); ?>
                    </span>

                  <?php endif; ?>


                  <h1 class="text-capitalize mb-2">
                    <?= $model["post"]["title"]; ?>
                  </h1>

                  <span class="badge bg-blue-lt mb-3">
                    <svg style="height: 12px" xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                      viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                      stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M11 3l9 9a1.5 1.5 0 0 1 0 2l-6 6a1.5 1.5 0 0 1 -2 0l-9 -9v-4a4 4 0 0 1 4 -4h4" />
                      <circle cx="9" cy="9" r="2" />
                    </svg>
                    <?= $model["post"]["category_name"]; ?>
                  </span>

                  <?php $tags = json_decode($model["post"]["tags"]) ; ?>
                  <?php foreach ($tags as $tag) : ?>
                  
                    <span class="badge bg-green-lt mb-3">
                      <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-hash"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 9l14 0" /><path d="M5 15l14 0" /><path d="M11 4l-4 16" /><path d="M17 4l-4 16" /></svg>
                      <?= $tag; ?>
                    </span>

                  <?php endforeach; ?>


                  <div class="post-meta d-flex">

                    <div class="post-meta-1 col-8 d-flex gap-2">
                      <a href="#" class="btn btn-sm border-0 gap-2">
                        <img src="<?= $baseUrl; ?>/assets/image/avatar/<?= $model["post"]["user_avatar"]; ?>" alt="" width="40px" class="rounded-5" />
                      </a>
                      <div class="post-meta-1-2 d-flex flex-column" style="font-weight:bold;">
                        <span><?= $model["post"]["user_name"]; ?></span>
                        <div style="font-size:11px;">
                          <?= "Diterbitkan : " . date("d M Y", strtotime($model["post"]["created_at"])); ?>
                        </div>
                      </div> 
                    </div>

                    <?php if ($model["post"]["is_published"] == 1) : ?>
                      <div class="post-meta-2 col-4 d-flex justify-content-end">
                        <button style="font-size:13px;" type="button" class="my-auto btn bg-dark text-white px-2 py-1 rounded-5 d-flex gap-1" data-bs-toggle="modal" data-bs-target="#myModel" id="shareBtn" data-bs-placement="top" title="Click Me!" >
                          <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="Communication / Share_iOS_Export">
                            <path id="Vector" d="M9 6L12 3M12 3L15 6M12 3V13M7.00023 10C6.06835 10 5.60241 10 5.23486 10.1522C4.74481 10.3552 4.35523 10.7448 4.15224 11.2349C4 11.6024 4 12.0681 4 13V17.8C4 18.9201 4 19.4798 4.21799 19.9076C4.40973 20.2839 4.71547 20.5905 5.0918 20.7822C5.5192 21 6.07899 21 7.19691 21H16.8036C17.9215 21 18.4805 21 18.9079 20.7822C19.2842 20.5905 19.5905 20.2839 19.7822 19.9076C20 19.4802 20 18.921 20 17.8031V13C20 12.0681 19.9999 11.6024 19.8477 11.2349C19.6447 10.7448 19.2554 10.3552 18.7654 10.1522C18.3978 10 17.9319 10 17 10" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                          </svg> Bagikan
                        </button>
                      </div>
                    <?php endif; ?>

                  </div>

                  <hr class="my-3" />
                  <img style="width:100%;" src="<?= $baseUrl; ?>/assets/image/thumbnail/<?= $model["post"]["thumbnail"]; ?>" class="img-fluid mb-2 rounded-4" />
                  
                  <!-- <br/>
                  <br/>
                  <br/> -->
                  <div class="my-4"></div>

                  <div class="markdown">
                    <?= $model["post"]["body"]; ?>
                  </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="myModel" tabindex="-1" aria-labelledby="myModelLabel" aria-hidden="true">
                    <?php $urlShare = $baseUrl."/show/".$model["post"]["id"]."/".$model["post"]["slug"] ?>
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myModelLabel">Bagikan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p>Bagikan tautan melalui</p>
                                <div class="d-flex align-items-center icons">                
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $urlShare; ?>" class="fs-5 d-flex align-items-center justify-content-center">
                                        <span class="social social-app-facebook"></span>
                                    </a>                 
                                    <a href="https://x.com/intent/tweet?url=<?= $urlShare; ?>" class="fs-5 d-flex align-items-center justify-content-center">
                                        <span class="social social-app-x"></span>
                                    </a>       
                                    <a href="https://t.me/share/url?url=<?= $urlShare; ?>" class="fs-5 d-flex align-items-center justify-content-center">
                                        <span class="social social-app-telegram"></span>
                                    </a>         
                                    <a href="https://api.whatsapp.com/send?text=<?= $urlShare; ?>" data-action="share/whatsapp/share" class="fs-5 d-flex align-items-center justify-content-center">
                                        <svg width="100%" height="100%" viewBox="-2.73 0 1225.016 1225.016" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path fill="#E0E0E0" d="M1041.858 178.02C927.206 63.289 774.753.07 612.325 0 277.617 0 5.232 272.298 5.098 606.991c-.039 106.986 27.915 211.42 81.048 303.476L0 1225.016l321.898-84.406c88.689 48.368 188.547 73.855 290.166 73.896h.258.003c334.654 0 607.08-272.346 607.222-607.023.056-162.208-63.052-314.724-177.689-429.463zm-429.533 933.963h-.197c-90.578-.048-179.402-24.366-256.878-70.339l-18.438-10.93-191.021 50.083 51-186.176-12.013-19.087c-50.525-80.336-77.198-173.175-77.16-268.504.111-278.186 226.507-504.503 504.898-504.503 134.812.056 261.519 52.604 356.814 147.965 95.289 95.36 147.728 222.128 147.688 356.948-.118 278.195-226.522 504.543-504.693 504.543z"/><linearGradient id="a" gradientUnits="userSpaceOnUse" x1="609.77" y1="1190.114" x2="609.77" y2="21.084"><stop offset="0" stop-color="#20b038"/><stop offset="1" stop-color="#60d66a"/></linearGradient><path fill="url(#a)" d="M27.875 1190.114l82.211-300.18c-50.719-87.852-77.391-187.523-77.359-289.602.133-319.398 260.078-579.25 579.469-579.25 155.016.07 300.508 60.398 409.898 169.891 109.414 109.492 169.633 255.031 169.57 409.812-.133 319.406-260.094 579.281-579.445 579.281-.023 0 .016 0 0 0h-.258c-96.977-.031-192.266-24.375-276.898-70.5l-307.188 80.548z"/><image overflow="visible" opacity=".08" width="682" height="639" xlink:href="FCC0802E2AF8A915.png" transform="translate(270.984 291.372)"/><path fill-rule="evenodd" clip-rule="evenodd" fill="#FFF" d="M462.273 349.294c-11.234-24.977-23.062-25.477-33.75-25.914-8.742-.375-18.75-.352-28.742-.352-10 0-26.25 3.758-39.992 18.766-13.75 15.008-52.5 51.289-52.5 125.078 0 73.797 53.75 145.102 61.242 155.117 7.5 10 103.758 166.266 256.203 226.383 126.695 49.961 152.477 40.023 179.977 37.523s88.734-36.273 101.234-71.297c12.5-35.016 12.5-65.031 8.75-71.305-3.75-6.25-13.75-10-28.75-17.5s-88.734-43.789-102.484-48.789-23.75-7.5-33.75 7.516c-10 15-38.727 48.773-47.477 58.773-8.75 10.023-17.5 11.273-32.5 3.773-15-7.523-63.305-23.344-120.609-74.438-44.586-39.75-74.688-88.844-83.438-103.859-8.75-15-.938-23.125 6.586-30.602 6.734-6.719 15-17.508 22.5-26.266 7.484-8.758 9.984-15.008 14.984-25.008 5-10.016 2.5-18.773-1.25-26.273s-32.898-81.67-46.234-111.326z"/><path fill="#FFF" d="M1036.898 176.091C923.562 62.677 772.859.185 612.297.114 281.43.114 12.172 269.286 12.039 600.137 12 705.896 39.633 809.13 92.156 900.13L7 1211.067l318.203-83.438c87.672 47.812 186.383 73.008 286.836 73.047h.255.003c330.812 0 600.109-269.219 600.25-600.055.055-160.343-62.328-311.108-175.649-424.53zm-424.601 923.242h-.195c-89.539-.047-177.344-24.086-253.93-69.531l-18.227-10.805-188.828 49.508 50.414-184.039-11.875-18.867c-49.945-79.414-76.312-171.188-76.273-265.422.109-274.992 223.906-498.711 499.102-498.711 133.266.055 258.516 52 352.719 146.266 94.195 94.266 146.031 219.578 145.992 352.852-.118 274.999-223.923 498.749-498.899 498.749z"/></svg>
                                    </a>                
                                </div>
                                <p>Atau salin tautan</p>
                                <div class="share-field field d-flex align-items-center justify-content-between">
                                    <span class="fas fa-link text-center"></span>
                                    <input id="share-input" type="text" value="<?= $urlShare; ?>">
                                    <button>Salin</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    

                <div class="card-footer d-flex gap-2">
                  <h2 class="page-title">
                    <?php echo $model["totalComments"]; ?>
                  </h2>
                  <h2 class="page-title">
                    Komentar
                  </h2>
                </div>
              </div>


              <div id="last-comment"></div>

              <div class="mt-3 mx-auto col-11 col-lg-8 col-xl-10 d-flex flex-column">
                <div class="card-body scrollable" style="height: 25rem">
                  <div class="chat">
                    <div class="chat-bubbles">
                      
                    <?php foreach ($model["comments"] as $comment) : ?>
                      <?php if( $model["user"] != null && $comment["user_id"] == $model["user"]->getId() ): ?>
                      <div class="chat-item">
                        <div class="row align-items-end justify-content-end">
                          <div class="col col-lg-6">
                            <div class="chat-bubble chat-bubble-me">
                              <div class="chat-bubble-title">
                                <div class="row d-flex">
                                  <div class="col-6 chat-bubble-author"><?= $comment["user_name"]; ?></div>
                                  <!-- delete comment -->
                                  <div class="col-6 dropdown d-flex justify-content-end">
                                    <a class="btn p-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                      <svg width="20px" height="20px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="#000000" class="bi bi-three-dots-vertical">
                                        <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                      </svg>
                                    </a>
                                    <ul class="dropdown-menu"><li><button class="dropdown-item" onclick="deleteComment(<?= $comment["id"] ?>)">Hapus</button></li></ul>
                                  </div>
                                </div>
                                <div style="font-size:12px;" class="col-auto chat-bubble-date"><?= date("d M Y", strtotime($comment["date"])); ?></div>
                              </div>
                              <div class="chat-bubble-body">
                                <p><?= $comment["body"]; ?></p>
                              </div>
                            </div>
                          </div>
                          <div class="col-auto"><span class="avatar" style="background-image: url(<?= $baseUrl; ?>/assets/image/avatar/<?= $comment["user_avatar"]; ?>)"></span>
                          </div>
                        </div>
                      </div>
                      <?php else: ?>
                      <div class="chat-item">
                        <div class="row align-items-end">
                            <div class="col-auto"><span class="avatar" style="background-image: url(<?= $baseUrl; ?>/assets/image/avatar/<?= $comment["user_avatar"]; ?>)"></span>
                            </div>
                            <div class="col col-lg-6">
                              <div class="chat-bubble">
                                <div class="chat-bubble-title">
                                  <div class="row">
                                    <div class="col chat-bubble-author"><?= $comment["user_name"]; ?></div>
                                  </div>
                                  <div style="font-size:12px;" class="col-auto chat-bubble-date"><?= date("d M Y", strtotime($comment["date"])); ?></div>
                                </div>
                                <div class="chat-bubble-body">
                                  <p><?= $comment["body"]; ?></p>
                                </div>
                              </div>
                            </div>
                        </div>
                      </div>
                      <?php endif; ?>
                    <?php endforeach ; ?>
                    
                    <div id="last-comment"></div>
                       
                    </div>
                  </div>
                </div>
                <div class="card-footer">
                  <div class="input-group input-group-flat">
                    <form id="form" action="" method="post" class="mx-auto d-flex justify-content-between col-12 col-sm-9 col-md-9 col-lg-9 col-xl-9">
                        <input id="post-id" name="post_id" type="hidden" class="form-control" value="<?= $model["post"]["id"]; ?>" />
                        <input id="comment" name="body" type="text" class="form-control" autocomplete="off" placeholder="Ketik komen" required/>
                        <button type="submit" class="btn btn-primary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
                          Kirim
                        </button>
                    </form>
                  </div>
                </div>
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
 
  <!-- Tabler Core -->
  <script src="<?= $baseUrl; ?>/assets/js/prism.js" defer></script>
  <script src="<?= $baseUrl; ?>/assets/js/tabler.min.js" defer></script>
  <script src="<?= $baseUrl; ?>/assets/js/demo.min.js" defer></script>
  <script src="<?= $baseUrl; ?>/assets/alertify/alertify.min.js"></script>

  <script>
            const baseUrl = <?= json_encode($baseUrl); ?>;

            const submitBtn = document.getElementById("submit");
            const anchorComment = document.getElementById("last-comment");
            alertify.set('notifier','position', 'top-center');

            async function createComment(request) {
              const formData = new FormData();
              formData.append("post_id", request.postId);
              formData.append("body", request.body);

              try {
                const response = await fetch(`${baseUrl}/api/comment/create`, {
                  method: "POST",
                  body: formData
                });

                // Check if redirected
                if (response.redirected) {
                  alertify.error("Login untuk berkomentar");
                  setTimeout(() => { window.location.href = response.url; }, 1000);
                  return;
                }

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
                alertify.error("Gagal terhubung ke server" + error.message);
              }
            }
            

            document.getElementById("form").addEventListener("submit", function (event) {
              event.preventDefault();
              const postIdValue = document.getElementById("post-id").value;
              const commentValue = document.getElementById("comment").value;
              createComment({
                postId: postIdValue,
                body: commentValue
              });
            });
            
            
            async function deleteComment(commentId) {
              const formData = new FormData();
              formData.append("comment_id", commentId);

              try {
                const response = await fetch(`${baseUrl}/api/comment/delete`, {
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
                alertify.error("Gagal terhubung ke server" + error.message);
              }
            }
            
            function scrollToCommentSection() {
              anchorComment.scrollIntoView();
            }
            
  </script>

  <script>
    document.addEventListener('DOMContentLoaded',function(e){
            let field = document.querySelector('.share-field');
            let input = document.getElementById('share-input');
            let copyBtn = document.querySelector('.share-field button');

            copyBtn.onclick = () =>{
                input.select();
                if(document.execCommand("copy")){
                    field.classList.add('active');
                    copyBtn.innerText = 'Disalin';
                    setTimeout(()=>{
                        field.classList.remove('active');
                        copyBtn.innerText = 'Salin';
                    },3500)
                }
            }
        })
  </script>

</body>

</html>
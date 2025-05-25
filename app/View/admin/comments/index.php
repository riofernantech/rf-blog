<div class="page-wrapper">
      <!-- Page header -->
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <h2 class="page-title">
                Komentar
              </h2>
              <div class="page-pretitle mt-2">
                Daftar komentar di seluruh postingan RF Blog yang telah di publikasi
              </div>
            </div>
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
                        <th>User</th>
                        <th>Tanggal</th>
                        <th>komentar</th>
                        <th class="w-1">Pilihan</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php if(isset($model["comments"])): ?>
                      <?php foreach ($model["comments"] as $comment) : ?>
                        <tr>
                          <td data-label="Thumbnail">
                            <div class="d-flex py-1 align-items-center">
                              <span class="avatar me-2" style="background-image: url(/assets/image/avatar/<?= $comment["user_avatar"]; ?>)"></span>
                            </div>
                          </td>
                          <td data-label="Title">
                            <div class="font-weight-medium text-wrap" style="width: 200px;">
                            
                              <?php if($model["user"]->getId() == $comment["user_id"]) : ?>
                                Anda
                              <?php else: ?>
                                <?= $comment["user_name"]; ?>
                              <?php endif; ?>

                            </div>
                          </td>
                          <td data-label="Title">
                              <?= $comment["date"]; ?>
                          </td>
                          <td data-label="Role">
                            <?= $comment["body"]; ?>
                          </td>
                          <td>
                            <div class="dropdown">
                              <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Pilihan
                              </button>
                              <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/show/<?= $comment["post_id"]; ?>/<?= $comment["post_slug"]; ?>">Tinjau</a></li>
                                <li><button class="dropdown-item" style="color:red;" onclick="deleteComment(<?= $comment["id"]; ?>)">Hapus</button></li>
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
                          <a class="page-link" href="/admin/management/comments/page/<?= $model["page"] - 1; ?> " tabindex="-1" aria-disabled="true"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg></a>
                        </li>
                        <li class="page-item"><a class="page-link" href="/admin/management/comments/page/<?= $model["page"] - 1; ?> "><?= $model["page"] - 1; ?></a></li>
                      <?php else: ?>
                        <li class="page-item disabled">
                          <a class="page-link" href="/admin/management/comments/page/<?= $model["page"] - 1; ?> " tabindex="-1" aria-disabled="true"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg></a>
                        </li>
                      <?php endif; ?>
                     
                      <li class="page-item active"><a class="page-link" href="/admin/management/comments/page/<?= $model["page"]; ?> "><?= $model["page"]; ?></a></li>
                     
                      <!-- if page < totalpages -->
                      <?php if($model["page"] < $model["totalpages"]): ?>
                        <li class="page-item"><a class="page-link" href="/admin/management/comments/page/<?= $model["page"] + 1; ?> "><?= $model["page"] + 1; ?></a></li>
                        <li class="page-item">
                          <a class="page-link" href="/admin/management/comments/page/<?= $model["page"] + 1; ?> "><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg></a>
                        </li>
                      <?php else: ?>
                        <li class="page-item disabled">
                          <a class="page-link" href="/admin/management/comments/page/<?= $model["page"] + 1; ?> "><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg></a>
                        </li>
                      <?php endif; ?>
                      
                    </ul>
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
                  Copyright &copy; 2023
                  <a href="." class="link-secondary">RFBlog</a>.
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
            alertify.set('notifier','position', 'top-center');

            function deleteComment(commentId) {
                // Buat objek FormData untuk mengirim data ke server
                let formData = new FormData();
                formData.append("id", commentId);

                // Kirim permintaan Ajax
                let xhr = new XMLHttpRequest();
                xhr.open("POST", "http://localhost:8000/api/comment/deletebypost", true);
                xhr.onreadystatechange = function () {
                    if ( xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200 ) {
                        // Permintaan Ajax selesai, tanggapi respons dari server
                        let response = JSON.parse(xhr.responseText);
                        if ( response["code"] == 200  ) {
                            alertify.success('Komen dihapus');
                            setTimeout(() => {
                              location.reload();
                              scrollToCommentSection();
                            }, 500)
                            console.log(response);
                        } else {
                            alertify.error(response.data);
                            console.log(response);
                        }
                    } else {
                     // alertify.error('Error');
                    }
                };
                xhr.send(formData);
            }
  </script>
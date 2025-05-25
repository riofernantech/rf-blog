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

            <div class="col-12">
              <div class="card">
                <div class="pb-8 table-responsive">
                  <table class="table table-vcenter text-nowrap card-table">
                    <thead>
                      <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th class="w-1">Pilihan</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php if(isset($model["categories"])): ?>
                      <?php foreach ($model["categories"] as $category) : ?>
                        <tr>
                          <td data-label="Title">
                            <div class="font-weight-medium text-wrap" style="width: 200px;">
                              <?= $category["name"]; ?>
                            </div>
                          </td>
                          <td data-label="Title">
                              <?= $category["desc"]; ?>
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
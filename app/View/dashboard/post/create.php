    <div class="page-wrapper">
      <!-- Page header -->
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <h2 class="page-title">
                Buat Postingan
              </h2>
            </div>
          </div>
        </div>
      </div>
      <!-- Page body -->
      <div class="page-body">
        <div class="container-xl">
          <div class="row row-cards">

            <div class="col-md-6 order-md-first">
              <div class="card">
                <div class="card-body">
                  <img id="thumbnail-preview" src="<?= $baseUrl; ?>/assets/image/thumbnail/default.png" class="object-fit-contain border rounded mb-2" width="250" height="150">
                  <div class="mb-3">
                    <div class="form-label">Thumbnail</div>
                    <div class="markdown text-secondary">Kamu bisa memberi Thumbnail, jika tidak maka thumbnail akan
                      menjadi default
                    </div>
                    <input id="thumbnail" type="file" class="form-control" style="width: 60%;" />
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 order-first">
              <div class="card">
                <div class="card-body">
                  <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input id="title-post" type="text" class="form-control" placeholder="Judul postingan" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Pilih Kategori</label>
                    <select type="text" class="form-select category_id" id="select-users" value="">
                      <?php foreach($model["categories"] as $category): ?>
                          <option value="<?= $category["id"]; ?>"> <?= $category["name"]; ?> </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Tag</label>
                    <div class="markdown text-secondary">(opsional), kosongkan jika tidak ingin memberi tag</div>
                    <div class="mt-3 col-6">
                      <input type="text" class="form-control tag-post" placeholder="..." >
                      <input type="text" class="form-control tag-post" placeholder="..." >
                      <input type="text" class="form-control tag-post" placeholder="..." >
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <form method="post">
                      <textarea id="tinymce-mytextarea">Hallo! buat postingan disini</textarea>
                    </form>
                  </div>
                </div>
              </div>
            </div>
            
            <span class="mt-2" id="loader"></span>

            <div class="mt-5 d-flex col-11 justify-content-end gap-3 mx-auto">
              <button id="cancel" type="submit" class="btn btn-primary">Batal</button>
              <button id="submit" type="submit" class="btn btn-success">Simpan</button>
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

  <script>
    window.env = {
      BASE_URL: <?= json_encode($baseUrl); ?>
    };
  </script>

  <!-- Tabler Core -->
  <script src="<?= $baseUrl; ?>/assets/alertify/alertify.min.js"></script>
  <script src="<?= $baseUrl; ?>/assets/tinymce/tinymce.min.js" type="text/javascript" charset="utf-8"></script>
  <script src="<?= $baseUrl; ?>/assets/js/tinymce.init.js"></script>
  <script src="<?= $baseUrl; ?>/assets/js/tabler.min.js" defer></script>
  <script src="<?= $baseUrl; ?>/assets/js/demo.min.js" defer></script>
  <script src="<?= $baseUrl; ?>/assets/js/tom-select.base.min.js" defer></script>

  <script>
    // @formatter:off
    document.addEventListener("DOMContentLoaded", function () {
      var el;
      window.TomSelect && (new TomSelect(el = document.getElementById('select-users'), {
        copyClassesToDropdown: false,
        dropdownParent: 'body',
        controlInput: '<input>',
        render: {
          item: function (data, escape) {
            if (data.customProperties) {
              return '<div><span class="dropdown-item-indicator">' + data.customProperties + '</span>' + escape(data.text) + '</div>';
            }
            return '<div>' + escape(data.text) + '</div>';
          },
          option: function (data, escape) {
            if (data.customProperties) {
              return '<div><span class="dropdown-item-indicator">' + data.customProperties + '</span>' + escape(data.text) + '</div>';
            }
            return '<div>' + escape(data.text) + '</div>';
          },
        },
      }));
    });
    // @formatter:on
  </script>

  <script>
    window.onbeforeunload = function (e) {
      e.preventDefault();
      e.returnValue = ""; 
    };

    window.onbeforeunload = null;

    const baseUrl = <?= json_encode($baseUrl); ?>;

    let loader = document.getElementById("loader");
    loader.style.display = "none";

    alertify.set('notifier','position', 'top-center');
    
    let thumbInput = document.getElementById("thumbnail");
    let thumbPreview = document.getElementById("thumbnail-preview");
   
    thumbInput.onchange = evt => { 
      const [file] = thumbInput.files;
      if (file) { thumbPreview.src = URL.createObjectURL(file) }
    }
    
    document.getElementById("cancel").addEventListener("click", (e) => {
      e.preventDefault();
      changeLocation(`${baseUrl}/dashboard/`);
    });

    document.getElementById("submit").addEventListener("click", async () => { 
      loader.style.display = "inline-block";
      try {
        const params = await getAllValues();
        await savePost(params);
        loader.style.display = "none";
      } catch (error) {
        loader.style.display = "none";
        alertify.error(error.message);
        return;
      }
    });

    async function savePost(request) {
      tinymce.activeEditor.uploadImages();

      const formData = new FormData();
      formData.append("title", request.title);
      formData.append("body", request.body);
      formData.append("thumbnail", request.thumbnail);
      formData.append("category_id", request.categoryId);
      formData.append("tags", request.tags);

      try {
        const response = await fetch(`${baseUrl}/api/post/create`, {
          method: "POST",
          body: formData
        });

        const data = await response.json();

        if (response.status === 201) {
          alertify.success(data.message);
          setTimeout(() => {
            changeLocation(`${baseUrl}/dashboard/postdraft/page/1`);
          }, 1000);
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

    async function getAllValues() {
        let titleValue = document.getElementById("title-post").value;
        let thumbnailValue = document.getElementById("thumbnail");
        let categoryValue = document.querySelector(".category_id").value;
        let tagsValue = getTags();    
        let bodyContent = await new Promise(resolve => {
          resolve(tinymce.activeEditor.getContent());
        });

        return {
          title: titleValue,
          thumbnail: thumbnailValue.files[0] ? thumbnailValue.files[0] : null,
          categoryId: categoryValue,
          tags: JSON.stringify(tagsValue),
          body: bodyContent
        };
    }
  
    function getTags(){
      let tagsInput = document.querySelectorAll(".tag-post");
      let tmpValue = [];
      let result = [];

      tagsInput.forEach(tag => {
        tmpValue.push(tag.value.trim());
      });

      try {
        tmpValue.forEach(value => {
          if (value !== "") {
            if (value.length > 10) {
                throw new Error("Tag tidak boleh lebih dari 10 karakter!");
            }
            if (result.indexOf(value) !== -1) {
                throw new Error("Tag tidak boleh duplikat!");  
            }
            if (isNumeric(value)) {
                throw new Error("Tag tidak boleh hanya berisi angka");
            }
            
            result.push(value);
          }
        });

        return result;
        
      } catch (error) {
        throw new Error(error.message);
      }
      
    }

    function isNumeric(value) { return /^-?\d+$/.test(value); }

    function changeLocation(url) {
      window.onbeforeunload = null;
      setTimeout(() => {
        window.location.href = url;
      }, 100);
    }

  </script>
  

</body>

</html>
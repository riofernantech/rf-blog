    
    <div class="page-wrapper">
      <!-- Page header -->
       <div class="mt-2 col-10 col-lg-7 col-md-7 mx-auto">
              <form id="form" action="/" method="get">
                <div class="input-icon">
                  <span class="input-icon-addon">
                    <!-- Download SVG icon from http://tabler-icons.io/i/search -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                      stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                      <path d="M21 21l-6 -6" />
                    </svg>
                  </span>
                  <input id="search-input" type="text" class="form-control" placeholder="Cari…">
                </div>
              </form>
      </div>
      <div class="page-header d-print-none">
        <div class="container-xl">
          <div class="row g-2 align-items-center">
            <div class="col">
              <!-- Page pre-title -->
              <div class="page-pretitle">
                Overview
              </div>
              <?php if($model["category"] != null): ?>
                 <h2 class="page-title">
                   <?= $model["category"]; ?>
                 </h2>
              <?php elseif($model["search"] != null): ?>
                  <h2 class="page-title">
                    <?= $model["search"]; ?>
                  </h2>  
              <?php else: ?>
                  <h2 class="page-title">
                    Semua Post
                  </h2>
              <?php endif; ?> 
            </div>

            <!-- Page title actions -->
            <div class="col-auto ms-auto">
              <div class="input-group">
                <button type="button" class="btn dropdown-toggle border-0 p-0 m-0" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <circle cx="6" cy="10" r="2" />
                    <line x1="6" y1="4" x2="6" y2="8" />
                    <line x1="6" y1="12" x2="6" y2="20" />
                    <circle cx="12" cy="16" r="2" />
                    <line x1="12" y1="4" x2="12" y2="14" />
                    <line x1="12" y1="18" x2="12" y2="20" />
                    <circle cx="18" cy="7" r="2" />
                    <line x1="18" y1="4" x2="18" y2="5" />
                    <line x1="18" y1="9" x2="18" y2="20" />
                  </svg>
                </button>
                <div class="dropdown-menu" style="">
                    <a class="dropdown-item order-latest" onclick="setOrder('DESC')">
                      Terbaru
                    </a>
                    <a class="dropdown-item order-oldest" onclick="setOrder('ASC')">
                      Terlama
                    </a>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
      <!-- Page body -->
      <div class="page-body">
        <div class="container-xl">
          <div id="container-post" class="row row-deck row-cards">
            
            <!-- v1 -->
            
          </div>
          <div class="page-load-status">
            <img src="/assets/loader/loader.svg" />
            <p class="infinite-scroll-last">End of content</p>
            <p class="infinite-scroll-error">No more pages to load</p>
          </div>
          <input id="category" type="hidden" value="<?= $model["category"]; ?>">
          <input id="search" type="hidden" value="<?= $model["search"]; ?>">
          
        </div>
      </div>

      <!-- triggered infinite scroll -->
      <div id="scroll-sentinel"></div>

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
  
  <script src="/assets/js/infinite-scroll.pkgd.min.js"></script>
  <script type="text/javascript" charset="utf-8"> 
           
            let containerPost = document.getElementById("container-post");
            let category = document.getElementById("category").value;
            let search = document.getElementById("search").value;
            let loader = document.querySelector(".page-load-status");

            let currentPage = 1;
            let isFetching = false;

            async function fetchPosts(page) {
                
                loader.style.display = "block";
                let order = getOrder();
                
                try {
                    let url = `http://localhost:8000/api/post/page/${page}?order=${order}`;

                    if (category) {
                      url = `http://localhost:8000/api/post/category/${category}/page/${page}?order=${order}`;
                    }

                    if (search) {
                      url = `http://localhost:8000/api/post/search/${search}/page/${page}?order=${order}`;
                    } 

                    const response = await fetch(url);
                    
                    if (!response.ok) {
                        loader.style.display = "none";
                        console.log('Error fetching data:', response.statusText);
                        return [];
                      }
                      
                    let data = await response.json();
                    
                    if ( data.code == 400) {
                      loader.style.display = "none";
                      return [];
                    }
                    
                    currentPage++;
                    return data.data.posts; // array posts

                } catch (error) {
                    loader.style.display = "none";
                    console.log(error);
                    
                    console.error('Error:', error);
                    return [];
                }
            }

            
            function renderPosts(posts) {
                let card = document.createElement('div');
                let content = generateCard(posts);
                card.innerHTML = content;
                containerPost.append( ...card.children );
            }

            function formatDate(date) {
              const options = { year: 'numeric', month: 'long', day: 'numeric' };
              return new Intl.DateTimeFormat('id-ID', options).format(new Date(date));
            }
   
            // make card html
            function generateCard(data) {
              let content = ``;
              data.forEach(function (data) {
                content += `
              <div class="mb-4 col-11 col-sm-5 col-md-5 col-lg-4 mx-auto">
                <div class="card card-sm h-100">
                <a href="/show/${data.id}/${data.slug}" class="d-block">
                  <img src="/assets/image/thumbnail/${data.thumbnail}" class="rounded-3 card-img-top">
                </a>
                <div class="card-body">
                  <span class="badge bg-blue-lt mb-1">
                    <svg style="height: 12px;" xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                      viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                      stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                      <path d="M11 3l9 9a1.5 1.5 0 0 1 0 2l-6 6a1.5 1.5 0 0 1 -2 0l-9 -9v-4a4 4 0 0 1 4 -4h4" />
                      <circle cx="9" cy="9" r="2" />
                    </svg>
                    ${data.category_name}
                  </span>
                  <a href="/show/${data.id}/${data.slug}" class="text-decoration-none nav-link">
                    <h3 class="card-title font-weight-bold mb-0">
                      ${data.title}
                    </h3>
                  </a>
                </div>
                <div class="card-footer">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <div class="d-flex align-items-center gap-2 font-weight-bold g-5 ">
                        <img src="/assets/image/avatar/${data.user_avatar}" alt="" width="30px" class="rounded-5" />
                        <div>${data.user_name}</div>
                      </div>
                    </div>
                    <div>
                      <div class=" text-muted">
                        <div>${formatDate(data.created_at)}</div>
                      </div>
                    </div>
                    <!-- <div class="ml-auto">
                      <a href="#" class="text-muted">
                    
                      </a>
                    </div> -->
                    </div>
                  </div>
                </div>
              </div>`;
              });
              
              return content;
            }

            async function handleScroll() {
                if (isFetching) return;
                isFetching = true;

                const posts = await fetchPosts(currentPage);
                loader.style.display = "none";
                if (posts.length > 0) {
                    renderPosts(posts);
                    isFetching = false;
                } else {
                    console.log('No more data.');
                }
            }

            // Intersection Observer untuk mendeteksi elemen sentinel 
            const observer = new IntersectionObserver(entries => {
               if (entries[0].isIntersecting) {
                 handleScroll();       
               } 
              }, { rootMargin: '200px'});
            
            observer.observe(document.getElementById('scroll-sentinel'));

            function searchPath() {
                let searchValue = document.getElementById("search-input").value;
                if(searchValue == ""){
                  return `/`;
                }
                return `/search/${searchValue}`;
            }
            
            document.getElementById("form").addEventListener("submit", function (event) {
              event.preventDefault();
              window.location.href = searchPath();
            });

            function setOrder(order) {
                localStorage.setItem("order", order);
                window.location.reload();
            }

            function getOrder() {
                return localStorage.getItem("order") || "DESC";
            }

            document.addEventListener("DOMContentLoaded", function () {
              if (getOrder() == 'DESC' || getOrder() == 'desc') {
                document.querySelector('.order-latest').classList.add('active');
              } else {
                document.querySelector('.order-oldest').classList.add('active');
              }
            });

          
  </script>


  <!-- Tabler Core -->
  <script src="/assets/js/tabler.min.js?1692870487" defer></script>
  <script src="/assets/js/demo.min.js?1692870487" defer></script>

</body>

</html>
@extends('clientWeb.base')

@section('clientContent')
    <style>
        .post-desc {
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
            padding: 0 20px;
        }

        .post-desc.expanded {
            -webkit-line-clamp: unset;
        }

        .like-effect {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.2);
            opacity: 0;
            pointer-events: none;
            transition: transform 0.4s ease, opacity 0.4s ease;
            z-index: 50;
        }

        .like-effect.show {
            transform: translate(-50%, -50%) scale(2.5);
            opacity: 1;
        }

        .like-effect i {
            font-size: 80px;
            color: white;
            text-shadow: 0 0 10px rgba(0, 0, 0, 0.228);
        }


        .thread-wrapper {
            position: relative;
            padding-left: 55px;
        }

        .reply-item {
            position: relative;
        }



        /* MOBILE SIDEBAR */
        @media (max-width: 992px) {
            #createForm.sidebar-mobile {
                position: fixed;
                top: 0;
                right: 0;
                width: 100%;
                height: 100vh;
                background: white;
                z-index: 9999;
                padding: 20px;
                overflow-y: auto;
                animation: slideLeft 0.3s ease forwards;
            }

            @keyframes slideLeft {
                from {
                    transform: translateX(100%);
                }

                to {
                    transform: translateX(0);
                }
            }
        }

        /* DESKTOP STICKY */
        @media (min-width: 992px) {
            #btnCreateWrapper {
                position: sticky;
                top: 110px;
                z-index: 50;
            }


            .sticky-desktop-wrapper {
                position: sticky;
                top: 170px;
                height: fit-content;
            }
        }
    </style>

    <div style="height: 90px"></div>

    <div class="container py-3" style="max-width: 1000px;">

        <!-- CREATE BUTTON (STICKY DESKTOP) -->
        <div id="btnCreateWrapper" class="text-end mb-3">
            <button id="btnCreate" class="btn btn-primary px-4 rounded-pill fw-semibold">
                <i class="bi bi-plus-circle me-1"></i>Create Post
            </button>
        </div>

        <div class="row" style="min-height: 50vh" id="layoutWrapper">
            <!-- POST LIST -->
            <div id="postList" class="col-12 col-lg-7">
                @if ($posts->isEmpty())
                    {{ 'Postingan Belum ada, jadilah yang pertama' }}
                @else
                    @foreach ($posts as $post)
                        <div class="card shadow-sm border-0 rounded-4 mb-4">

                            <!-- HEADER -->
                            <div class="d-flex align-items-center p-3">
                                @if (empty($post->user->prflImg))
                                    <img src="{{ asset('staticImages/noprofile.jpeg') }}" class="rounded-circle me-3 "
                                        width="48" height="48" style="object-position:center; object-fit:cover">
                                @else
                                    <img src="{{ asset('images/users/' . $post->user->prflImg) }}"
                                        class="rounded-circle me-3 object-cover object-center" width="48" height="48"
                                        style="object-fit:cover">
                                @endif

                                <div>
                                    <h6 class="fw-bold mb-0">{{ $post->user->name }}</h6>
                                    <small class="text-muted">
                                        {{ $post->created_at->diffForHumans() }} · <i class="bi bi-globe-americas"></i>
                                    </small>
                                </div>
                            </div>

                            <!-- CAPTION -->
                            <p class="mb-2 post-desc" id="desc-{{ $post->id }}">
                                {!! nl2br(e($post->desc)) !!}
                            </p>
                            <button class="btn btn-link  p-0  read-more-btn" style="width:fit-content; margin:10px 20px"
                                data-id="{{ $post->id }}" style="display:none;">
                                Lihat selengkapnya
                            </button>

                            <!-- IMAGE -->
                            <div class="position-relative">

                                @if (empty($post->postImg))
                                    {{ '' }}
                                @else
                                    <img class="w-100" style="max-height: 420px; object-fit: cover;"
                                        src="{{ asset('images/posts/' . $post->postImg) }}">
                                @endif
                                <div id="like-effect-{{ $post->id }}" class="like-effect">
                                    <i class="bi bi-hand-thumbs-up-fill"></i>
                                </div>
                            </div>

                            <!-- REACTIONS -->
                            <div class="d-flex justify-content-between align-items-center px-3 py-2">
                                <div>
                                    <i id="like-icon-{{ $post->id }}"
                                        class="{{ $post->likes->count() > 0 ? 'bi bi-hand-thumbs-up-fill' : 'bi bi-hand-thumbs-up' }}  text-primary"></i>
                                    <small id="like-count-{{ $post->id }}" class="fw-semibold">

                                        {{ $post->likes->count() }}
                                        {{ ($post->likes->count() == 0 ? '' : $post->likes->count() > 1) ? 'likes' : 'like' }}

                                    </small>

                                </div>
                                <small class="text-muted">{{ $post->comments->where('id_post', $post->id)->count() }}
                                    {{ ($post->comments->where('id_post', $post->id)->count() == 0 ? '' : $post->comments->count() > 1) ? 'comments' : 'comment' }}
                                </small>
                            </div>

                            <hr class="my-0 py-0">

                            <!-- ACTION BUTTONS -->
                            <div class="d-flex justify-content-around text-center py-1">
                                <button type="button" onclick="likeButton({{ $post->id }})"
                                    class="btn btn-light flex-fill fw-semibold py-2">
                                    <i class="{{ $post->likes->where('id_user', Auth::user()->id)->count() > 0 ? 'bi bi-hand-thumbs-up-fill' : 'bi bi-hand-thumbs-up' }} me-1 "
                                        id="btn-like-{{ $post->id }}"></i>
                                    like
                                </button>
                                <button class="btn btn-light flex-fill fw-semibold"
                                    onclick="showAllComments({{ $post->id }})">
                                    Comment
                                </button>


                                {{-- <button class="btn btn-light flex-fill fw-semibold py-2"
                                    onclick="sharePost('{{ $post->id }}')">
                                    <i class="bi bi-share me-2"></i>Share
                                </button> --}}

                            </div>

                            <hr class="my-0">

                            <div class="p-3 rounded comment-auth" id="comment-auth-{{ $post->id }}">
                                @foreach ($post->comments->where('id_user', Auth::user()->id)->where('id_comment', null) as $comment)
                                    {{-- ITEM KOMENTAR UTAMA --}}
                                    <div id="comment-{{ $comment->id }}" class="d-flex mb-3">

                                        {{-- Avatar --}}
                                        @if (empty($comment->user->prflImg))
                                            <img src="{{ asset('staticImages/noprofile.jpeg') }}"
                                                class="rounded-circle me-3" width="48" height="48"
                                                style="object-fit:cover">
                                        @else
                                            <img src="{{ asset('images/users/' . $comment->user->prflImg) }}"
                                                class="rounded-circle me-3" width="48" height="48"
                                                style="object-fit:cover">
                                        @endif

                                        <div>
                                            <h6 class="fw-bold mb-1">
                                                {{ $comment->user->name }}
                                                <small class="text-muted">•
                                                    {{ $comment->created_at->diffForHumans() }}</small>
                                            </h6>

                                            <p class="mb-1">{{ $comment->comment }}</p>

                                            <button class="reply-btn btn" data-comment-id="{{ $comment->id }}"
                                                data-parent-id="{{ $comment->id }}"
                                                data-user-id="{{ $comment->user->id }}"
                                                data-username="{{ $comment->user->name }}"
                                                onclick="replyTo(this, {{ $post->id }})">
                                                <i class="bi bi-reply"></i>
                                                Balas
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Wadah untuk reply/comment anak --}}
                                    <div id="thread-{{ $comment->id }}" class="ms-5">
                                        @foreach ($comment->replies as $reply)
                                            <div id="comment-{{ $reply->id }}" class="d-flex mb-3 mt-2">

                                                {{-- Avatar --}}
                                                @if (empty($reply->user->prflImg))
                                                    <img src="{{ asset('staticImages/noprofile.jpeg') }}"
                                                        class="rounded-circle me-3" width="38" height="38"
                                                        style="object-fit:cover">
                                                @else
                                                    <img src="{{ asset('images/users/' . $reply->user->prflImg) }}"
                                                        class="rounded-circle me-3" width="38" height="38"
                                                        style="object-fit:cover">
                                                @endif

                                                <div>
                                                    <h6 class="fw-semibold mb-1">
                                                        {{ $reply->user->name }}
                                                        <small class="text-muted">•
                                                            {{ $reply->created_at->diffForHumans() }}</small>
                                                    </h6>

                                                    <p class="mb-1">{{ $reply->comment }}</p>

                                                    <button class="reply-btn btn" data-comment-id="{{ $reply->id }}"
                                                        data-parent-id="{{ $reply->id_comment }}"
                                                        data-user-id="{{ $reply->user->id }}"
                                                        data-username="{{ $reply->user->name }}"
                                                        onclick="replyTo(this, {{ $post->id }})">
                                                        <i class="bi bi-reply"></i>
                                                        Balas
                                                    </button>
                                                </div>

                                            </div>

                                            {{-- Thread untuk child reply berikutnya --}}
                                            <div id="thread-{{ $reply->id }}" class="ms-5"></div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>

                            <div class="p-3 rounded comment-all d-none" id="comment-all-{{ $post->id }}">
                                @foreach ($post->comments->where('id_comment', null) as $comment)
                                    {{-- ITEM KOMENTAR UTAMA --}}
                                    <div id="comment-{{ $comment->id }}" class="d-flex mb-3">

                                        {{-- Avatar --}}
                                        @if (empty($comment->user->prflImg))
                                            <img src="{{ asset('staticImages/noprofile.jpeg') }}"
                                                class="rounded-circle me-3" width="48" height="48"
                                                style="object-fit:cover">
                                        @else
                                            <img src="{{ asset('images/users/' . $comment->user->prflImg) }}"
                                                class="rounded-circle me-3" width="48" height="48"
                                                style="object-fit:cover">
                                        @endif

                                        <div>
                                            <h6 class="fw-bold mb-1">
                                                {{ $comment->user->name }}
                                                <small class="text-muted">•
                                                    {{ $comment->created_at->diffForHumans() }}</small>
                                            </h6>

                                            <p class="mb-1">{{ $comment->comment }}</p>

                                            <button class="reply-btn btn" data-comment-id="{{ $comment->id }}"
                                                data-parent-id="{{ $comment->id }}"
                                                data-user-id="{{ $comment->user->id }}"
                                                data-username="{{ $comment->user->name }}"
                                                onclick="replyTo(this, {{ $post->id }})">
                                                <i class="bi bi-reply"></i>
                                                Balas
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Wadah untuk reply/comment anak --}}
                                    <div id="thread-{{ $comment->id }}" class="ms-5">
                                        @foreach ($comment->replies as $reply)
                                            <div id="comment-{{ $reply->id }}" class="d-flex mb-3 mt-2">

                                                {{-- Avatar --}}
                                                @if (empty($reply->user->prflImg))
                                                    <img src="{{ asset('staticImages/noprofile.jpeg') }}"
                                                        class="rounded-circle me-3" width="38" height="38"
                                                        style="object-fit:cover">
                                                @else
                                                    <img src="{{ asset('images/users/' . $reply->user->prflImg) }}"
                                                        class="rounded-circle me-3" width="38" height="38"
                                                        style="object-fit:cover">
                                                @endif

                                                <div>
                                                    <h6 class="fw-semibold mb-1">
                                                        {{ $reply->user->name }}
                                                        <small class="text-muted">•
                                                            {{ $reply->created_at->diffForHumans() }}</small>
                                                    </h6>

                                                    <p class="mb-1">{{ $reply->comment }}</p>

                                                    <button class="reply-btn btn" data-comment-id="{{ $reply->id }}"
                                                        data-parent-id="{{ $reply->id_comment }}"
                                                        data-user-id="{{ $reply->user->id }}"
                                                        data-username="{{ $reply->user->name }}"
                                                        onclick="replyTo(this, {{ $post->id }})">
                                                        <i class="bi bi-reply"></i>
                                                        Balas
                                                    </button>
                                                </div>

                                            </div>

                                            {{-- Thread untuk child reply berikutnya --}}
                                            <div id="thread-{{ $reply->id }}" class="ms-5"></div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>

                            <div class="p-3 d-flex align-items-center">
                                @if (empty(Auth::user()->prflImg))
                                    <img src="{{ asset('staticImages/noprofile.jpeg') }}" class="rounded-circle me-3 "
                                        width="48" height="48" style="object-position:center; object-fit:cover">
                                @else
                                    <img src="{{ asset('images/users/' . Auth::user()->prflImg) }}"
                                        class="rounded-circle me-3 object-cover object-center" width="48"
                                        height="48" style="object-fit:cover">
                                @endif

                                <input type="text" placeholder="Write a comment..."
                                    class="form-control rounded-pill px-3 commentInput" data-post="{{ $post->id }}"
                                    data-parent="" data-reply-user="" id="replyInput">

                            </div>

                        </div>
                    @endforeach
                @endif
            </div>


            <!-- CREATE FORM (STICKY DESKTOP) -->
            <div id="createForm" class="col-12 col-lg-5 d-none">
                <div id="createFormSticky" class="sticky-desktop-wrapper">
                    <div class="card shadow-sm border-0 rounded-4 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-3">Create New Post</h5>

                            <button id="btnClose" class="btn btn-sm btn-danger d-lg-none">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>

                        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
                            @csrf
                            <textarea class="form-control mb-3" rows="4" name="desc" placeholder="What's on your mind?" required></textarea>
                            <input type="file" class="form-control mb-3" name="postImg" accept="image/*">
                            <button class="btn btn-primary w-100 fw-semibold">
                                <i class="bi bi-send-fill me-2"></i>Post
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        const btnCreate = document.getElementById("btnCreate");
        const createForm = document.getElementById("createForm");
        const btnClose = document.getElementById("btnClose");

        btnCreate.addEventListener("click", () => {
            createForm.classList.toggle("d-none");

            if (window.innerWidth < 992) {
                createForm.classList.add("sidebar-mobile");
            }
        });

        btnClose.addEventListener("click", () => {
            createForm.classList.add("d-none");
            createForm.classList.remove("sidebar-mobile");
        });

        function likeButton(id_post) {
            fetch(`{{ url('/api/likes') }}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        'id_post': id_post
                    })
                })
                .then(response => response.json())
                .then(data => {
                    const icon = document.getElementById(`like-icon-${id_post}`)
                    const counter = document.getElementById(`like-count-${id_post}`)
                    const btnLike = document.getElementById(`btn-like-${id_post}`)
                    const likeEffect = document.getElementById(`like-effect-${id_post}`);
                    let current = parseInt(counter.innerText);

                    if (data.status == 'liked') {
                        icon.classList.remove('bi-hand-thumbs-up');
                        btnLike.classList.remove('bi-hand-thumbs-up');
                        icon.classList.add('bi-hand-thumbs-up-fill');
                        btnLike.classList.add('bi-hand-thumbs-up-fill');
                        current++;
                        if (current == 0) {
                            counter.innerText = current;
                            icon.classList.remove('bi-hand-thumbs-up-fill');
                            icon.classList.add('bi-hand-thumbs-up');
                        } else if (current > 1) {
                            counter.innerText = current + ' ' + 'likes';
                        } else {
                            counter.innerText = current + ' ' + 'like';
                        }

                        likeEffect.classList.add('show');
                        setTimeout(() => {
                            likeEffect.classList.remove('show');
                        }, 500);
                    } else if (data.status == 'unliked') {
                        btnLike.classList.add('bi-hand-thumbs-up');
                        btnLike.classList.remove('bi-hand-thumbs-up-fill');
                        current--;
                        if (current == 0) {
                            counter.innerText = current;
                            icon.classList.remove('bi-hand-thumbs-up-fill');
                            icon.classList.add('bi-hand-thumbs-up');
                        } else if (current > 1) {
                            counter.innerText = current + ' ' + 'likes';
                        } else {
                            counter.innerText = current + ' ' + 'like';
                        }
                    }
                })
                .catch(error => {
                    console.log(error);
                });
        }

        document.querySelectorAll('.post-desc').forEach(function(desc) {
            const id = desc.id.replace('desc-', '');
            const btn = document.querySelector(`.read-more-btn[data-id="${id}"]`);

            const lineHeight = parseFloat(getComputedStyle(desc).lineHeight);
            const maxHeight = lineHeight * 4;
            if (desc.scrollHeight <= maxHeight) {
                btn.style.display = "none";
            }

            btn.addEventListener('click', function() {
                desc.classList.toggle('expanded');
                btn.textContent = desc.classList.contains('expanded') ?
                    "Lihat lebih sedikit" :
                    "Lihat selengkapnya";
            });
        });

        function replyTo(button, postId) {
            const commentId = button.dataset.commentId;
            const parentId = button.dataset.parentId || commentId;
            const userId = button.dataset.userId;
            const username = button.dataset.username;

            const input = document.querySelector(`.commentInput[data-post="${postId}"]`);

            input.dataset.parent = parentId;
            input.dataset.replyUser = userId;
            input.placeholder = "Reply to " + username + "...";
            input.value = `@${username} `;
            input.focus();
        }

        document.querySelectorAll('.commentInput').forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();

                    const comment = this.value.trim();
                    if (!comment) return;

                    // --- Ambil parent asli ---
                    const parentId = this.dataset.parent || null;

                    fetch('/api/comments', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document
                                    .querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content')
                            },
                            body: JSON.stringify({
                                comment: comment,
                                id_post: this.dataset.post,
                                id_comment: parentId, // <-- PENTING
                                id_user_reply: this.dataset.replyUser || null
                            })
                        })
                        .then(res => res.json())
                        .then(data => {

                            // RESET INPUT
                            this.value = "";
                            this.placeholder = "Write a comment...";
                            this.dataset.parent = "";
                            this.dataset.replyUser = "";

                            let container;


                            if (!data.id_comment) {
                                container = this.closest('.card').querySelector('.p-3.rounded');
                            } else {
                                // thread parent harus ada
                                container = document.querySelector(`#thread-${data.id_comment}`);

                                // kalau belum ada — buat baru
                                if (!container) {
                                    document
                                        .querySelector(`#comment-${data.id_comment}`)
                                        .insertAdjacentHTML('afterend',
                                            `<div id="thread-${data.id_comment}" class="thread-wrapper ms-5 mt-2"></div>`
                                        );

                                    container = document.querySelector(`#thread-${data.id_comment}`);
                                }
                            }

                            let imgComment;

                            if (data.id_comment !== null) {
                                imgComment = '38';
                            } else {
                                imgComment = '48';
                            }
                            const block = `
                    <div class="d-flex mb-3 reply-item" id="comment-${data.id}">
                        <img src="${data.avatar}" width="${ imgComment}" height="${ imgComment}" class="rounded-circle me-2 " style="object-fit:cover">
                        <div>
                            <h6 class="fw-semibold mb-1">
                                ${data.username}
                                <small class="text-muted">• baru saja</small>
                            </h6>
                            <p class="mb-1">${data.comment}</p>

                            <button class="btn  reply-btn"
                                data-comment-id="${data.id}"
                                data-parent-id="${data.id_comment || data.id}"    
                                data-user-id="${data.user_id}"
                                data-username="${data.username}"
                                onclick="replyTo(this, ${data.id_post})">
                                <i class="bi bi-reply"></i> Balas
                            </button>
                        </div>
                    </div>
                `;

                            // masukkan komentar ke dalam kontainer parent
                            container.insertAdjacentHTML('beforeend', block);
                        });
                }
            });

            input.addEventListener('input', function() {

                if (this.value.trim() === "") {
                    this.dataset.parent = "";
                    this.dataset.replyUser = "";
                    this.placeholder = "Write a comment...";
                }

            });
        });

        // function openIgPopup(post) {

        //     // Isi data
        //     document.getElementById("igPopupImg").src = post.image;
        //     document.getElementById("igPopupUserImg").src = post.user_img;
        //     document.getElementById("igPopupUserName").textContent = post.user_name;
        //     document.getElementById("igPopupDesc").innerHTML = post.description;

        //     // Comments
        //     let commentHTML = "";
        //     post.comments.forEach(c => {
        //         commentHTML += `
    //     <div style="margin-bottom:10px">
    //         <strong>${c.user}</strong> ${c.text}
    //     </div>
    //   `;
        //     });
        //     document.getElementById("igPopupComments").innerHTML = commentHTML;

        //     // Show popup
        //     document.getElementById("igPopup").style.display = "flex";
        // }

        // function closeIgPopup() {
        //     document.getElementById("igPopup").style.display = "none";
        // }

        // function sendComment() {
        //     alert("logic comment di sini");
        // }

        function showAllComments(postId) {
            document.getElementById('comment-auth-' + postId).classList.add('d-none');
            document.getElementById('comment-all-' + postId).classList.remove('d-none');
        }
    </script>
@endsection

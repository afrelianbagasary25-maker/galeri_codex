@extends('layouts.guest')

@section('title', ($media->judul ?? 'Foto') . ' - SMKN 4 Bogor')

@section('content')
<style>
  .media-show .card-media{ border:0; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.06); overflow:hidden; }
  .media-show .thumb{ width:100%; aspect-ratio:16/9; background:#000; }
  .media-show .thumb img,.media-show .thumb video{ width:100%; height:100%; object-fit:cover; }
  .btn-icon{ width:40px; height:40px; border-radius:10px; border:1px solid #e5e7eb; background:#fff; display:inline-flex; align-items:center; justify-content:center; color:#475569; cursor:pointer; transition:all 0.3s; }
  .btn-icon:hover{ background:#f3f4f6; border-color:#d1d5db; }
  .btn-like{ border-color:#fee2e2; }
  .btn-like.active{ color:#ef4444; border-color:#fecaca; background:#fff5f5; }
  .comment-item{ border-bottom:1px solid #eef2f7; padding:.75rem 0; }
</style>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-teal-700 via-teal-600 to-slate-700 py-8 overflow-hidden">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-teal-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-slate-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('gallery') }}" class="inline-flex items-center text-teal-100 hover:text-white transition mb-4">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Galeri
        </a>
        <h1 class="text-3xl sm:text-4xl font-bold text-white">{{ $media->judul ?? 'Foto' }}</h1>
    </div>
</section>

<div class="bg-gradient-to-b from-slate-50 to-white dark:from-slate-900 dark:to-slate-800 min-h-screen">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <div class="lg:col-span-2">
        <!-- Media Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg overflow-hidden">
          <!-- Media Container -->
          <div class="relative w-full bg-black aspect-video overflow-hidden">
            @if($media->tipe==='foto')
              <img src="{{ $media->path_or_url }}" alt="{{ $media->judul }}" class="w-full h-full object-cover">
            @else
              <video controls preload="metadata" class="w-full h-full">
                <source src="{{ $media->path_or_url }}">
              </video>
            @endif
          </div>

          <!-- Media Info -->
          <div class="p-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ $media->judul }}</h2>
            @if($media->deskripsi)
              <p class="text-gray-600 dark:text-gray-400 mb-6">{{ $media->deskripsi }}</p>
            @endif

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-3 pt-6 border-t border-gray-200 dark:border-slate-700">
              @php $liked = auth()->check() ? $media->likes()->where('user_id', auth()->id())->exists() : false; @endphp
              
              <!-- Like Button with Counter -->
              <button type="button" class="like-btn inline-flex items-center gap-2 px-4 py-2 rounded-lg border-2 transition-all duration-300 {{ $liked ? 'bg-red-50 dark:bg-red-900/20 border-red-300 dark:border-red-700 text-red-600 dark:text-red-400' : 'bg-gray-50 dark:bg-slate-700 border-gray-300 dark:border-slate-600 text-gray-700 dark:text-gray-300 hover:border-red-300 dark:hover:border-red-700' }}" data-id="{{ $media->id }}" data-liked="{{ $liked ? '1' : '0' }}" title="Suka">
                <i class="bi {{ $liked ? 'bi-heart-fill' : 'bi-heart' }} text-lg"></i>
                <span class="text-sm font-semibold like-count" data-id="{{ $media->id }}">{{ $media->likes_count ?? $media->likes()->count() }}</span>
              </button>

              <!-- Share Button with Dropdown -->
              <div class="relative group">
                <button class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border-2 border-gray-300 dark:border-slate-600 bg-gray-50 dark:bg-slate-700 text-gray-700 dark:text-gray-300 hover:border-teal-400 dark:hover:border-teal-500 transition-all duration-300" type="button" title="Bagikan">
                  <i class="bi bi-share text-lg"></i>
                  <span class="text-sm font-semibold">Bagikan</span>
                </button>
                <div class="absolute left-0 mt-2 w-56 bg-white dark:bg-slate-700 rounded-lg shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-10 border border-gray-200 dark:border-slate-600">
                  <a class="share-btn flex items-center gap-3 px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-teal-50 dark:hover:bg-slate-600 rounded-t-lg transition-colors" href="#" data-platform="whatsapp">
                    <i class="bi bi-whatsapp text-lg text-green-600"></i>
                    <span>WhatsApp</span>
                  </a>
                  <a class="share-btn flex items-center gap-3 px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-teal-50 dark:hover:bg-slate-600 transition-colors" href="#" data-platform="facebook">
                    <i class="bi bi-facebook text-lg text-blue-600"></i>
                    <span>Facebook</span>
                  </a>
                  <a class="share-btn flex items-center gap-3 px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-teal-50 dark:hover:bg-slate-600 transition-colors" href="#" data-platform="twitter">
                    <i class="bi bi-twitter text-lg text-sky-500"></i>
                    <span>Twitter</span>
                  </a>
                  <hr class="my-1 border-gray-200 dark:border-slate-600">
                  <a class="copy-link flex items-center gap-3 px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-teal-50 dark:hover:bg-slate-600 rounded-b-lg transition-colors" href="#">
                    <i class="bi bi-link-45deg text-lg text-purple-600"></i>
                    <span>Salin Link</span>
                  </a>
                </div>
              </div>

              <!-- Download Button -->
              <a href="{{ route('media.download', $media) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border-2 border-green-400 dark:border-green-600 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 hover:bg-green-100 dark:hover:bg-green-900/40 transition-all duration-300" title="Unduh">
                <i class="bi bi-download text-lg"></i>
                <span class="text-sm font-semibold">Unduh</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Comments Section -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-6 mt-8">
          <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">
            <i class="fas fa-comments mr-2"></i>Komentar
          </h3>
          <div id="comments" class="space-y-4 mb-6"></div>
          
          @auth
          <form id="commentForm" class="mt-6 pt-6 border-t border-gray-200 dark:border-slate-700">
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tambah Komentar</label>
              <textarea class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent dark:bg-slate-700 dark:text-white" name="body" rows="3" maxlength="300" placeholder="Tulis komentar Anda (maks 300 karakter)..." required></textarea>
            </div>
            <button class="px-6 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg transition-all duration-300" type="submit">
              <i class="fas fa-paper-plane mr-2"></i>Kirim Komentar
            </button>
          </form>
          @else
            <div class="bg-teal-50 dark:bg-teal-900/20 border border-teal-200 dark:border-teal-800 rounded-lg p-4 text-center">
              <p class="text-gray-700 dark:text-gray-300 mb-3">Silakan login untuk menambahkan komentar</p>
              <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg transition-all duration-300">
                <i class="fas fa-lock mr-2"></i>Masuk
              </a>
            </div>
          @endauth
        </div>
      </div>

      <!-- Sidebar -->
      <div class="lg:col-span-1">
        <!-- Info Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-6 sticky top-24">
          <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">
            <i class="fas fa-info-circle mr-2"></i>Informasi
          </h3>
          
          <div class="space-y-4">
            <!-- Date -->
            <div class="pb-4 border-b border-gray-200 dark:border-slate-700">
              <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                <i class="fas fa-calendar mr-2"></i>Tanggal
              </p>
              <p class="font-semibold text-gray-900 dark:text-white">
                {{ $media->created_at->locale('id')->translatedFormat('d M Y') }}
              </p>
            </div>

            <!-- Category -->
            @if($media->kategori)
            <div class="pb-4 border-b border-gray-200 dark:border-slate-700">
              <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">
                <i class="fas fa-tag mr-2"></i>Kategori
              </p>
              <p class="font-semibold text-gray-900 dark:text-white">
                {{ $media->kategori }}
              </p>
            </div>
            @endif

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
async function loadComments(){
  const res = await fetch(`{{ route('media.comments.index', $media) }}`);
  if(!res.ok) return;
  const items = await res.json();
  const wrap = document.getElementById('comments');
  wrap.innerHTML = items.map(it=>`<div class="comment-item"><strong>${it.name}</strong> <span class="text-muted small">${it.created_at}</span><div>${it.body.replaceAll('<','&lt;')}</div></div>`).join('') || '<div class="text-muted">Belum ada komentar.</div>';
}
loadComments();

document.addEventListener('click', async (e)=>{
  const btn = e.target.closest('.like-btn');
  if(!btn) return;
  const mediaId = btn.getAttribute('data-id');
  const isLiked = btn.getAttribute('data-liked') === '1';
  const loggedIn = {{ auth()->check() ? 'true' : 'false' }};
  if(!loggedIn){ window.location = "{{ route('login') }}"; return; }
  const url = `/media/${mediaId}/like`;
  const res = await fetch(url, { method: isLiked ? 'DELETE' : 'POST', headers: { 'X-CSRF-TOKEN': window.csrf, 'Accept':'application/json' }});
  if(!res.ok) return;
  const data = await res.json();
  const countEl = document.querySelector(`.like-count[data-id='${mediaId}']`);
  if(countEl) countEl.textContent = data.count;
  btn.setAttribute('data-liked', data.liked ? '1' : '0');
  btn.classList.toggle('active', data.liked);
  const icon = btn.querySelector('i');
  if(icon) icon.className = data.liked ? 'bi bi-heart-fill' : 'bi bi-heart';
});

const form = document.getElementById('commentForm');
if(form){
  form.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const body = form.body.value.trim();
    if(!body) return;
    const res = await fetch(`{{ route('media.comments.store', $media) }}`, {
      method: 'POST', headers: { 'X-CSRF-TOKEN': window.csrf, 'Accept':'application/json', 'Content-Type':'application/json' },
      body: JSON.stringify({ body })
    });
    if(res.ok){ form.reset(); loadComments(); }
  });
}

// Share functionality
document.addEventListener('click', (e) => {
  const shareBtn = e.target.closest('.share-btn');
  if(!shareBtn) return;
  e.preventDefault();
  
  const platform = shareBtn.getAttribute('data-platform');
  const url = window.location.href;
  const title = '{{ $media->judul }}';
  const text = `Lihat foto/video ini: ${title}`;
  
  const shareUrls = {
    whatsapp: `https://wa.me/?text=${encodeURIComponent(text + ' ' + url)}`,
    facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`,
    twitter: `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}`
  };
  
  if(shareUrls[platform]){
    window.open(shareUrls[platform], '_blank', 'width=600,height=400');
  }
});

// Copy link functionality
document.addEventListener('click', (e) => {
  const copyBtn = e.target.closest('.copy-link');
  if(!copyBtn) return;
  e.preventDefault();
  
  const url = window.location.href;
  navigator.clipboard.writeText(url).then(() => {
    const originalText = copyBtn.innerHTML;
    copyBtn.innerHTML = '<i class="bi bi-check-circle"></i> Tersalin!';
    setTimeout(() => {
      copyBtn.innerHTML = originalText;
    }, 2000);
  }).catch(() => {
    alert('Gagal menyalin link');
  });
});
</script>
@endsection

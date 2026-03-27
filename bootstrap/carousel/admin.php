<!doctype html>
<html lang="en" class="h-full">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Whisk &amp; Bake Admin Panel</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&amp;family=DM+Sans:wght@400;500;600&amp;display=swap" rel="stylesheet">
  <style>
    body {
      box-sizing: border-box;
    }
    .font-display { font-family: 'Playfair Display', serif; }
    .font-body { font-family: 'DM Sans', sans-serif; }
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-fade-in {
      animation: fadeIn 0.3s ease-out forwards;
    }
    
    .toast {
      animation: slideIn 0.3s ease-out, fadeOut 0.3s ease-out 2.7s forwards;
    }
    
    @keyframes slideIn {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes fadeOut {
      from { opacity: 1; }
      to { opacity: 0; }
    }
    
    .spinner {
      border: 2px solid #f3f3f3;
      border-top: 2px solid #d4a853;
      border-radius: 50%;
      width: 16px;
      height: 16px;
      animation: spin 0.8s linear infinite;
      display: inline-block;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .file-upload-area {
      border: 2px dashed #5a3a39;
      transition: all 0.3s ease;
    }

    .file-upload-area:hover {
      border-color: #d4a853;
      background-color: #fff8e7;
    }

    .file-upload-area.dragover {
      border-color: #d4a853;
      background-color: #fff8e7;
      transform: scale(1.02);
    }
  </style>
  <style>@view-transition { navigation: auto; }</style>
  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
  <script src="/_sdk/element_sdk.js" type="text/javascript"></script>
 </head>
 <body class="h-full font-body" style="background-color: #fffdf3;">
  <div id="app-wrapper" class="h-full w-full flex flex-col overflow-hidden"><!-- Header -->
   <header class="px-6 py-4 border-b flex-shrink-0" style="background-color: #fffdf3; border-color: #5a3a39;">
    <div class="max-w-full flex items-center justify-between">
     <div class="flex items-center gap-3"><!-- Logo -->
      <div class="w-12 h-12 rounded-xl flex items-center justify-center font-display text-xl font-bold" style="background-color: #d4a853; color: #fffdf3;">
       W&amp;B
      </div>
      <div>
       <h1 id="panel-title" class="font-display text-2xl font-bold" style="color: #5a3a39;">Whisk &amp; Bake</h1>
       <p class="text-sm" style="color: #8a6a69;">Admin Dashboard</p>
      </div>
     </div>
     <div class="flex items-center gap-2"><span class="px-3 py-1 rounded-full text-sm font-medium" style="background-color: #e8f5e8; color: #2d7a2d;"> ● Online </span>
     </div>
    </div>
   </header><!-- Main Content -->
   <main class="flex-1 overflow-hidden p-6">
    <div class="h-full max-w-full">
     <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 h-full"><!-- Left: Product Form -->
      <div class="rounded-2xl p-6 shadow-lg flex flex-col overflow-hidden" style="background-color: #ffffff; border: 2px solid #5a3a39;">
       <div class="flex items-center gap-3 mb-6 flex-shrink-0">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #fff8e7;">
         <svg class="w-5 h-5" style="color: #d4a853;" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
         </svg>
        </div>
        <h2 id="form-heading" class="font-display text-xl font-semibold" style="color: #5a3a39;">Add New Product</h2>
       </div>
       <div class="flex-1 overflow-y-auto pr-2">
        <form id="product-form" class="space-y-5">
         <div><label for="product-name" class="block text-sm font-medium mb-2" style="color: #5a3a39;">Product Name</label> <input type="text" id="product-name" required class="w-full px-4 py-3 rounded-xl border-2 focus:outline-none focus:ring-2 transition-all" style="background-color: #fffdf3; border-color: #5a3a39; color: #5a3a39;" placeholder="e.g., Chocolate Croissant">
         </div>
         <div class="grid grid-cols-2 gap-4">
          <div><label for="product-price" class="block text-sm font-medium mb-2" style="color: #5a3a39;">Price (₱)</label> <input type="number" id="product-price" required min="0" step="0.01" class="w-full px-4 py-3 rounded-xl border-2 focus:outline-none focus:ring-2 transition-all" style="background-color: #fffdf3; border-color: #5a3a39; color: #5a3a39;" placeholder="0.00">
          </div>
          <div><label for="product-stocks" class="block text-sm font-medium mb-2" style="color: #5a3a39;">Stock Qty</label> <input type="number" id="product-stocks" required min="0" class="w-full px-4 py-3 rounded-xl border-2 focus:outline-none focus:ring-2 transition-all" style="background-color: #fffdf3; border-color: #5a3a39; color: #5a3a39;" placeholder="0">
          </div>
         </div>
         <div><label class="block text-sm font-medium mb-2" style="color: #5a3a39;">Product Image</label>
          <div id="file-upload-area" class="file-upload-area rounded-xl p-6 text-center cursor-pointer" style="background-color: #fffdf3;"><input type="file" id="product-image" accept="image/*" class="hidden">
           <svg class="w-12 h-12 mx-auto mb-3" style="color: #d4a853;" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
           </svg>
           <p class="font-medium mb-1" style="color: #5a3a39;">Click to upload or drag &amp; drop</p>
           <p class="text-sm" style="color: #8a6a69;">PNG, JPG, GIF up to 10MB</p>
          </div>
          <p id="file-name" class="text-sm mt-2 hidden" style="color: #5a3a39;"></p>
         </div><!-- Image Preview -->
         <div id="image-preview" class="hidden"><label class="block text-sm font-medium mb-2" style="color: #5a3a39;">Preview</label>
          <div class="relative w-full h-48 rounded-xl overflow-hidden" style="background-color: #fffdf3; border: 2px solid #5a3a39;"><img id="preview-img" class="w-full h-full object-contain" alt="Product preview" loading="lazy"> <button type="button" id="remove-image" class="absolute top-2 right-2 w-8 h-8 rounded-full flex items-center justify-center text-white transition-all hover:scale-110" style="background-color: #5a3a39;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg></button>
          </div>
         </div><button type="submit" id="submit-btn" class="w-full py-3 px-6 rounded-xl font-semibold text-white transition-all hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2" style="background-color: #d4a853;">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
          </svg><span id="submit-text">Add Product</span> </button>
         <div id="limit-warning" class="hidden text-center text-sm py-2 px-4 rounded-lg" style="background-color: #fff3cd; color: #856404;">
          ⚠️ Maximum product limit (999) reached. Please delete some products first.
         </div>
        </form>
       </div>
      </div><!-- Right: Product List -->
      <div class="rounded-2xl p-6 shadow-lg flex flex-col overflow-hidden" style="background-color: #ffffff; border: 2px solid #5a3a39;">
       <div class="flex items-center justify-between mb-6 flex-shrink-0">
        <div class="flex items-center gap-3">
         <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: #fff8e7;">
          <svg class="w-5 h-5" style="color: #d4a853;" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
          </svg>
         </div>
         <h2 id="table-heading" class="font-display text-xl font-semibold" style="color: #5a3a39;">Product Inventory</h2>
        </div><span id="product-count" class="px-3 py-1 rounded-full text-sm font-medium" style="background-color: #fff8e7; color: #d4a853;"> 0 items </span>
       </div><!-- Table -->
       <div class="flex-1 overflow-auto">
        <table class="w-full">
         <thead class="sticky top-0" style="background-color: #ffffff;">
          <tr style="border-bottom: 2px solid #5a3a39;">
           <th class="text-left py-3 px-4 font-semibold text-sm" style="color: #5a3a39;">Product</th>
           <th class="text-right py-3 px-4 font-semibold text-sm" style="color: #5a3a39;">Price</th>
           <th class="text-right py-3 px-4 font-semibold text-sm" style="color: #5a3a39;">Stock</th>
           <th class="text-center py-3 px-4 font-semibold text-sm" style="color: #5a3a39;">Action</th>
          </tr>
         </thead>
         <tbody id="product-table-body"><!-- Products will be rendered here -->
         </tbody>
        </table><!-- Empty State -->
        <div id="empty-state" class="py-12 text-center">
         <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: #fff8e7;">
          <svg class="w-8 h-8" style="color: #d4a853;" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
          </svg>
         </div>
         <p class="font-medium" style="color: #5a3a39;">No products yet</p>
         <p class="text-sm mt-1" style="color: #8a6a69;">Add your first product using the form</p>
        </div>
       </div>
      </div>
     </div>
    </div>
   </main><!-- Toast Container -->
   <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>
  </div>
  <script>
    // Default configuration
    const defaultConfig = {
      panel_title: 'Whisk & Bake',
      form_heading: 'Add New Product',
      table_heading: 'Product Inventory',
      background_color: '#fffdf3',
      surface_color: '#ffffff',
      text_color: '#5a3a39',
      primary_color: '#d4a853',
      secondary_color: '#8a6a69'
    };

    let config = { ...defaultConfig };
    let products = [];
    let deleteConfirmId = null;
    let selectedImageData = null;

    // LocalStorage functions
    function saveProducts() {
      try {
        localStorage.setItem('whisk_bake_products', JSON.stringify(products));
      } catch (e) {
        console.error('Failed to save products:', e);
      }
    }

    function loadProducts() {
      try {
        const stored = localStorage.getItem('whisk_bake_products');
        if (stored) {
          products = JSON.parse(stored);
          renderProducts();
        }
      } catch (e) {
        console.error('Failed to load products:', e);
      }
    }

    // Generate unique ID
    function generateId() {
      return 'prod_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    }

    // Toast notification function
    function showToast(message, type = 'success') {
      const container = document.getElementById('toast-container');
      const toast = document.createElement('div');
      toast.className = 'toast px-4 py-3 rounded-xl shadow-lg flex items-center gap-2';
      toast.style.backgroundColor = type === 'success' ? '#e8f5e8' : '#fee2e2';
      toast.style.color = type === 'success' ? '#2d7a2d' : '#dc2626';
      
      const icon = type === 'success' 
        ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>'
        : '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
      
      toast.innerHTML = `${icon}<span class="font-medium">${message}</span>`;
      container.appendChild(toast);
      
      setTimeout(() => toast.remove(), 3000);
    }

    // File upload handling
    const fileInput = document.getElementById('product-image');
    const fileUploadArea = document.getElementById('file-upload-area');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const fileName = document.getElementById('file-name');
    const removeImageBtn = document.getElementById('remove-image');

    fileUploadArea.addEventListener('click', () => fileInput.click());

    fileUploadArea.addEventListener('dragover', (e) => {
      e.preventDefault();
      fileUploadArea.classList.add('dragover');
    });

    fileUploadArea.addEventListener('dragleave', () => {
      fileUploadArea.classList.remove('dragover');
    });

    fileUploadArea.addEventListener('drop', (e) => {
      e.preventDefault();
      fileUploadArea.classList.remove('dragover');
      const files = e.dataTransfer.files;
      if (files.length > 0) {
        handleFileSelect(files[0]);
      }
    });

    fileInput.addEventListener('change', (e) => {
      if (e.target.files.length > 0) {
        handleFileSelect(e.target.files[0]);
      }
    });

    function handleFileSelect(file) {
      if (!file.type.startsWith('image/')) {
        showToast('Please select an image file', 'error');
        return;
      }

      if (file.size > 10 * 1024 * 1024) {
        showToast('File size must be less than 10MB', 'error');
        return;
      }

      const reader = new FileReader();
      reader.onload = (e) => {
        selectedImageData = e.target.result;
        previewImg.src = selectedImageData;
        imagePreview.classList.remove('hidden');
        fileName.textContent = file.name;
        fileName.classList.remove('hidden');
      };
      reader.readAsDataURL(file);
    }

    removeImageBtn.addEventListener('click', () => {
      selectedImageData = null;
      fileInput.value = '';
      imagePreview.classList.add('hidden');
      fileName.classList.add('hidden');
    });

    // Render products table
    function renderProducts() {
      const tbody = document.getElementById('product-table-body');
      const emptyState = document.getElementById('empty-state');
      const productCount = document.getElementById('product-count');
      const limitWarning = document.getElementById('limit-warning');
      
      productCount.textContent = `${products.length} item${products.length !== 1 ? 's' : ''}`;
      limitWarning.classList.toggle('hidden', products.length < 999);
      
      if (products.length === 0) {
        tbody.innerHTML = '';
        emptyState.classList.remove('hidden');
        return;
      }
      
      emptyState.classList.add('hidden');
      
      // Sort products by created_at descending
      const sortedProducts = [...products].sort((a, b) => 
        new Date(b.created_at) - new Date(a.created_at)
      );
      
      tbody.innerHTML = sortedProducts.map((product, index) => {
        const isConfirming = deleteConfirmId === product.id;
        const stockStatus = product.stocks === 0 ? 'Out of Stock' : product.stocks < 10 ? 'Low Stock' : 'In Stock';
        const stockColor = product.stocks === 0 ? '#dc2626' : product.stocks < 10 ? '#d97706' : '#2d7a2d';
        const stockBg = product.stocks === 0 ? '#fee2e2' : product.stocks < 10 ? '#fef3c7' : '#e8f5e8';
        
        return `
          <tr data-id="${product.id}" class="animate-fade-in" style="border-bottom: 1px solid #5a3a39; animation-delay: ${index * 0.05}s;">
            <td class="py-4 px-4">
              <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0" style="background-color: #fff8e7; border: 1px solid #5a3a39;">
                  ${product.image_data 
                    ? `<img src="${product.image_data}" alt="${product.product_name}" class="w-full h-full object-cover" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                       <div class="w-full h-full items-center justify-center hidden" style="background-color: #fff8e7;">
                         <span style="font-size: 24px;">🧁</span>
                       </div>`
                    : `<div class="w-full h-full flex items-center justify-center"><span style="font-size: 24px;">🧁</span></div>`
                  }
                </div>
                <div>
                  <p class="font-medium" style="color: #5a3a39;">${product.product_name}</p>
                  <span class="text-xs px-2 py-0.5 rounded-full" style="background-color: ${stockBg}; color: ${stockColor};">${stockStatus}</span>
                </div>
              </div>
            </td>
            <td class="py-4 px-4 text-right">
              <span class="font-semibold" style="color: #5a3a39;">₱${product.price.toFixed(2)}</span>
            </td>
            <td class="py-4 px-4 text-right">
              <span class="font-medium" style="color: #5a3a39;">${product.stocks}</span>
            </td>
            <td class="py-4 px-4 text-center">
              ${isConfirming 
                ? `<div class="flex items-center justify-center gap-2">
                     <button onclick="confirmDelete('${product.id}')" class="px-3 py-1 rounded-lg text-sm font-medium text-white" style="background-color: #dc2626;">Delete</button>
                     <button onclick="cancelDelete()" class="px-3 py-1 rounded-lg text-sm font-medium text-white" style="background-color: #5a3a39;">Cancel</button>
                   </div>`
                : `<button onclick="startDelete('${product.id}')" class="p-2 rounded-lg transition-colors" style="color: #dc2626;" onmouseover="this.style.backgroundColor='#fee2e2'" onmouseout="this.style.backgroundColor='transparent'">
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                     </svg>
                   </button>`
              }
            </td>
          </tr>
        `;
      }).join('');
    }

    // Delete confirmation functions
    window.startDelete = function(id) {
      deleteConfirmId = id;
      renderProducts();
    };

    window.cancelDelete = function() {
      deleteConfirmId = null;
      renderProducts();
    };

    window.confirmDelete = function(id) {
      products = products.filter(p => p.id !== id);
      deleteConfirmId = null;
      saveProducts();
      renderProducts();
      showToast('Product deleted successfully');
    };

    // Form submission
    const form = document.getElementById('product-form');
    const submitBtn = document.getElementById('submit-btn');
    const submitText = document.getElementById('submit-text');
    
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      
      if (products.length >= 999) {
        showToast('Maximum product limit reached', 'error');
        return;
      }
      
      const productName = document.getElementById('product-name').value.trim();
      const price = parseFloat(document.getElementById('product-price').value);
      const stocks = parseInt(document.getElementById('product-stocks').value);
      
      if (!productName || isNaN(price) || isNaN(stocks)) {
        showToast('Please fill in all required fields', 'error');
        return;
      }
      
      // Show loading state briefly for visual feedback
      submitBtn.disabled = true;
      submitText.textContent = 'Adding...';
      
      setTimeout(() => {
        const newProduct = {
          id: generateId(),
          product_name: productName,
          price: price,
          stocks: stocks,
          image_data: selectedImageData || '',
          created_at: new Date().toISOString()
        };
        
        products.push(newProduct);
        saveProducts();
        renderProducts();
        
        form.reset();
        selectedImageData = null;
        imagePreview.classList.add('hidden');
        fileName.classList.add('hidden');
        
        submitBtn.disabled = false;
        submitText.textContent = 'Add Product';
        showToast('Product added successfully!');
      }, 300);
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
      loadProducts();
      document.getElementById('panel-title').textContent = config.panel_title;
      document.getElementById('form-heading').textContent = config.form_heading;
      document.getElementById('table-heading').textContent = config.table_heading;
    });
  </script>
 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9c48463e86f55fe4',t:'MTc2OTUxNzE2My4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
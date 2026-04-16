@extends('layouts.app')

@section('title', $product->name . ' - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" id="mainImage">
                @if($product->images)
                <div class="row mt-3 px-3">
                    @foreach($product->images as $image)
                    <div class="col-3">
                        <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail" style="cursor: pointer; height: 80px; object-fit: cover;" onclick="changeImage(this.src)">
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
        <div class="col-md-6">
            @if($product->sale_price)
            <span class="badge bg-danger">Save {{ $product->discount_percentage }}%</span>
            @endif
            <span class="badge badge-organic">Organic Certified</span>
            
            <h1 class="mt-3">{{ $product->name }}</h1>
            <p class="text-muted">SKU: {{ $product->sku }}</p>
            
            <div class="mb-3">
                @if($product->sale_price)
                <h2 class="text-success">৳{{ $product->sale_price }}</h2>
                <h5 class="text-muted text-decoration-line-through">৳{{ $product->regular_price }}</h5>
                @else
                <h2 class="text-success">৳{{ $product->regular_price }}</h2>
                @endif
            </div>
            
            <div class="mb-4">
                <h5>Product Description</h5>
                <p>{{ $product->description }}</p>
            </div>
            
            <div class="mb-4">
                <h5>Stock Status</h5>
                @if($product->stock_status == 'in_stock')
                <span class="badge bg-success">In Stock ({{ $product->quantity }} available)</span>
                @else
                <span class="badge bg-danger">Out of Stock</span>
                @endif
            </div>
            
            @if($product->stock_status == 'in_stock')
            <form action="{{ route('cart.add') }}" method="POST" class="row g-3 align-items-center">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                <div class="col-auto">
                    <label for="quantity" class="form-label">Quantity:</label>
                </div>
                <div class="col-auto">
                    <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="{{ $product->quantity }}" style="width: 100px;">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </form>
            @endif
            
            <!-- Social Sharing Section -->
            <div class="mt-5 border-top pt-4">
                <h6 class="mb-3">Share this product:</h6>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    @php
                        $shareUrl = route('products.show', $product->slug);
                        $shareMessage = "🌱 Check out '{$product->name}' - Organic Bangladesh";
                    @endphp
                    
                    <!-- Facebook -->
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" 
                       target="_blank" 
                       class="btn btn-light btn-sm border rounded-pill d-flex align-items-center gap-1 px-3" 
                       title="Share on Facebook">
                        <i class="fab fa-facebook-f text-primary"></i>
                        <span class="ms-1">Facebook</span>
                    </a>
                    
                    <!-- WhatsApp -->
                    <a href="https://wa.me/?text={{ urlencode($shareMessage . ' ' . $shareUrl) }}" 
                       target="_blank" 
                       class="btn btn-light btn-sm border rounded-pill d-flex align-items-center gap-1 px-3" 
                       title="Share on WhatsApp">
                        <i class="fab fa-whatsapp text-success"></i>
                        <span class="ms-1">WhatsApp</span>
                    </a>
                    
                    <!-- Copy Link Button -->
                    <div class="btn-group">
                        <button type="button" 
                                class="btn btn-outline-success btn-sm dropdown-toggle rounded-pill px-3" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false"
                                id="copyLinkBtn">
                            <i class="fas fa-link me-1"></i> Copy Link
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="#" onclick="copyToClipboard('{{ $shareUrl }}')">
                                    <i class="fas fa-copy me-2"></i> Copy Product Link
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" onclick="copyToClipboard('{{ $shareMessage }} {{ $shareUrl }}')">
                                    <i class="fas fa-paragraph me-2"></i> Copy with Message
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#qrCodeModal">
                                    <i class="fas fa-qrcode me-2 text-info"></i> Generate QR Code
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Copy Success Message -->
                <div id="copyAlert" class="alert alert-success alert-dismissible fade show mt-2 d-none" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <span id="copyMessage"></span>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                </div>
            </div>
            
            <div class="mt-4">
                <p><i class="fas fa-truck text-success"></i> Free shipping on orders over ৳1000</p>
                <p><i class="fas fa-undo text-success"></i> 7-day return policy</p>
                <p><i class="fas fa-shield-alt text-success"></i> Secure payment with SSLCommerz</p>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-5">
        <h3>Related Products</h3>
        <div class="row">
            @foreach($relatedProducts as $relatedProduct)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <img src="{{ asset('storage/' . $relatedProduct->image) }}" class="card-img-top" alt="{{ $relatedProduct->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ Str::limit($relatedProduct->name, 40) }}</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-success fw-bold">৳{{ $relatedProduct->price }}</span>
                            <span class="badge badge-organic">Organic</span>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="{{ route('products.show', $relatedProduct->slug) }}" class="btn btn-sm btn-outline-success w-100">View Details</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrCodeModal" tabindex="-1" aria-labelledby="qrCodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrCodeModalLabel">QR Code for {{ $product->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <!-- QR Code Container -->
                <div id="qrcode" class="mb-3 d-flex justify-content-center">
                    <!-- QR code will appear here -->
                </div>
                <p class="text-muted small mb-2">Scan to view product details</p>
                <p class="text-muted small"><i class="fas fa-link me-1"></i> {{ route('products.show', $product->slug) }}</p>
                <div class="d-flex justify-content-center gap-2">
                    <button class="btn btn-success btn-sm" onclick="downloadQRCode()" id="downloadQRBtn">
                        <i class="fas fa-download me-1"></i> Download QR
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Product image change function
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}

// Copy to clipboard function
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showCopyAlert('Link copied to clipboard!');
        
        const btn = document.getElementById('copyLinkBtn');
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check me-1"></i> Copied!';
        btn.classList.add('btn-success');
        btn.classList.remove('btn-outline-success');
        
        setTimeout(() => {
            btn.innerHTML = originalHTML;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-success');
        }, 2000);
    }).catch(err => {
        console.error('Failed to copy: ', err);
        showCopyAlert('Failed to copy. Please try again.', 'danger');
    });
}

function showCopyAlert(message, type = 'success') {
    const alert = document.getElementById('copyAlert');
    const messageSpan = document.getElementById('copyMessage');
    
    alert.classList.remove('d-none', 'alert-danger', 'alert-success');
    alert.classList.add(`alert-${type}`);
    messageSpan.textContent = message;
    
    setTimeout(() => {
        alert.classList.add('d-none');
    }, 3000);
}

// QR Code Functionality using Google Charts API (Works 100%)
let currentQRCodeUrl = '';

document.getElementById('qrCodeModal').addEventListener('show.bs.modal', function() {
    const shareUrl = '{{ route('products.show', $product->slug) }}';
    currentQRCodeUrl = shareUrl;
    
    // Clear previous QR code
    const qrContainer = document.getElementById('qrcode');
    qrContainer.innerHTML = '';
    
    // Generate QR code using Google Charts API (Most reliable)
    generateQRCodeWithGoogleAPI(shareUrl, qrContainer);
});

// Method 1: Using Google Charts API (Most Reliable)
function generateQRCodeWithGoogleAPI(url, container) {
    // Encode the URL properly
    const encodedUrl = encodeURIComponent(url);
    
    // Google Charts QR Code API
    const qrCodeUrl = `https://chart.googleapis.com/chart?cht=qr&chs=200x200&chl=${encodedUrl}&choe=UTF-8&chld=H`;
    
    // Create image element
    const img = document.createElement('img');
    img.src = qrCodeUrl;
    img.alt = 'QR Code';
    img.style.border = '10px solid white';
    img.style.borderRadius = '10px';
    img.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
    img.id = 'qrCodeImage';
    
    container.appendChild(img);
}

// Method 2: Alternative - Using QRServer API
function generateQRCodeWithQRServer(url, container) {
    const encodedUrl = encodeURIComponent(url);
    const qrCodeUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodedUrl}&format=png`;
    
    const img = document.createElement('img');
    img.src = qrCodeUrl;
    img.alt = 'QR Code';
    img.style.border = '10px solid white';
    img.style.borderRadius = '10px';
    img.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
    img.id = 'qrCodeImage';
    
    container.appendChild(img);
}

// Method 3: Fallback using GoQR.me
function generateQRCodeWithGoQR(url, container) {
    const encodedUrl = encodeURIComponent(url);
    const qrCodeUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodedUrl}`;
    
    const img = document.createElement('img');
    img.src = qrCodeUrl;
    img.alt = 'QR Code';
    img.style.border = '10px solid white';
    img.style.borderRadius = '10px';
    img.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
    img.id = 'qrCodeImage';
    
    container.appendChild(img);
}

// Download QR Code function
function downloadQRCode() {
    const qrImage = document.getElementById('qrCodeImage');
    if (!qrImage) {
        showCopyAlert('Please wait for QR code to load', 'warning');
        return;
    }
    
    try {
        // Create a temporary canvas
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        canvas.width = qrImage.naturalWidth || 200;
        canvas.height = qrImage.naturalHeight || 200;
        
        // Draw the image
        ctx.drawImage(qrImage, 0, 0);
        
        // Add branding text at the bottom
        ctx.fillStyle = '#2e7d32';
        ctx.font = 'bold 14px Arial';
        ctx.textAlign = 'center';
        ctx.fillText('Organic Bangladesh', canvas.width/2, canvas.height - 20);
        ctx.font = '10px Arial';
        ctx.fillText('{{ $product->name }}', canvas.width/2, canvas.height - 5);
        
        // Create download link
        const link = document.createElement('a');
        const fileName = `organic-{{ Str::slug($product->name) }}-qr.png`;
        link.download = fileName;
        link.href = canvas.toDataURL('image/png');
        
        // Trigger download
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Show success message
        showCopyAlert('QR Code downloaded successfully!');
        
        // Change button text temporarily
        const btn = document.getElementById('downloadQRBtn');
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check me-1"></i> Downloaded!';
        setTimeout(() => {
            btn.innerHTML = originalHTML;
        }, 2000);
        
    } catch (error) {
        console.error('Download error:', error);
        
        // Fallback: Direct image download
        try {
            const link = document.createElement('a');
            link.download = `organic-{{ Str::slug($product->name) }}-qr.png`;
            link.href = qrImage.src;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        } catch (fallbackError) {
            console.error('Fallback download error:', fallbackError);
            showCopyAlert('Failed to download QR code. Please try right-click and "Save image as".', 'danger');
        }
    }
}

// Test QR Code URL
function testQRCode() {
    const testUrl = 'https://organic-bangladesh.test/products/organic-honey';
    console.log('Testing QR Code with URL:', testUrl);
    
    // Open in new tab to test
    window.open(testUrl, '_blank');
}

// Initialize when modal opens
document.addEventListener('DOMContentLoaded', function() {
    // Preload QR code library if needed
    const qrModal = document.getElementById('qrCodeModal');
    if (qrModal) {
        qrModal.addEventListener('shown.bs.modal', function() {
            // If Google API fails, try alternative
            setTimeout(() => {
                const qrImg = document.getElementById('qrCodeImage');
                if (!qrImg || !qrImg.complete || qrImg.naturalWidth === 0) {
                    console.log('Google API failed, trying alternative...');
                    const container = document.getElementById('qrcode');
                    container.innerHTML = '';
                    generateQRCodeWithQRServer(currentQRCodeUrl, container);
                }
            }, 1000);
        });
    }
});

// Share button animation
document.querySelectorAll('.btn-light').forEach(btn => {
    btn.addEventListener('click', function() {
        this.classList.add('animate__animated', 'animate__pulse');
        setTimeout(() => {
            this.classList.remove('animate__animated', 'animate__pulse');
        }, 300);
    });
});
</script>

<style>
/* Additional styles */
.btn-light {
    transition: all 0.3s ease;
    border: 1px solid #dee2e6 !important;
}

.btn-light:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.dropdown-menu {
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.alert {
    animation: slideDown 0.3s;
}

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

#qrCodeImage {
    max-width: 100%;
    height: auto;
}
</style>
@endsection
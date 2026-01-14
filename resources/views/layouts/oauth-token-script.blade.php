<script>
    // OAuth2 Token - Auto-sync dengan sessionStorage
    @if(session('api_token'))
        const token = '{{ session('api_token') }}';
        sessionStorage.setItem('api_token', token);
        console.log('✅ OAuth2 JWT Token active (SHA-256, 30min expiration)');
        console.log('Token length:', token.length, 'characters');
    @else
        // Check if token exists in sessionStorage
        const existingToken = sessionStorage.getItem('api_token');
        if (existingToken) {
            console.log('ℹ️  Using existing OAuth2 token from session');
        } else {
            console.log('⚠️  No OAuth2 token found. Please login.');
        }
    @endif

    // Global helper function untuk API calls dengan token
    window.apiCall = async function(endpoint, options = {}) {
        const token = sessionStorage.getItem('api_token');
        
        if (!token) {
            console.error('❌ No token available. Please login first.');
            return null;
        }

        const defaultOptions = {
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        };

        const finalOptions = {
            ...defaultOptions,
            ...options,
            headers: {
                ...defaultOptions.headers,
                ...(options.headers || {})
            }
        };

        try {
            const response = await fetch(endpoint, finalOptions);
            const data = await response.json();
            
            if (!response.ok) {
                console.error('API Error:', data);
            }
            
            return data;
        } catch (error) {
            console.error('Network Error:', error);
            return null;
        }
    };

    // Log token info on page load
    window.addEventListener('DOMContentLoaded', function() {
        const token = sessionStorage.getItem('api_token');
        if (token) {
            console.log('🔐 OAuth2 Token Info:');
            console.log('  - Length:', token.length, 'chars');
            console.log('  - First 50 chars:', token.substring(0, 50) + '...');
            console.log('  - Algorithm: SHA-256');
            console.log('  - Expiration: 30 minutes');
        }
    });
</script>

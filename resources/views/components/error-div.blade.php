<div>
    @if ($errors->any())
    <div class="error-container animate-fade-in">
        <div class="error-content">
            <div class="error-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <div class="error-message">
                @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
                @break
                @endforeach
            </div>
            <button class="error-close" onclick="this.parentElement.parentElement.style.display='none';">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>

    <style>
        .error-container {
            margin: 20px 0;
            border-radius: 12px;
            background-color: #FEF2F2;
            border: 1px solid #FECACA;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }
        
        .error-content {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            position: relative;
        }
        
        .error-icon {
            flex-shrink: 0;
            color: #EF4444;
            width: 24px;
            height: 24px;
            margin-right: 16px;
        }
        
        .error-message {
            flex-grow: 1;
            font-size: 16px;
            font-weight: 500;
            color: #B91C1C;
            line-height: 1.5;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .error-close {
            flex-shrink: 0;
            background: transparent;
            border: none;
            cursor: pointer;
            color: #9CA3AF;
            width: 20px;
            height: 20px;
            padding: 0;
            transition: color 0.2s;
        }
        
        .error-close:hover {
            color: #6B7280;
        }
        
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    @endif
</div>
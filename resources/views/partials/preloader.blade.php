<!-- SteelCity Preloader -->
<style>
    /* Preloader Overlay */
    #preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #ffffff;
        z-index: 99999;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: opacity 0.6s ease-out, visibility 0.6s ease-out;
    }

    .loader-container {
        position: relative;
        width: 80px;
        height: 80px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .loader-ring {
        position: absolute;
        width: 100%;
        height: 100%;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #fd7e14;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    .loader-icon {
        color: #343a40;
        font-size: 1.8rem;
        animation: pulse 1.5s ease-in-out infinite;
    }

    .loader-text {
        position: absolute;
        bottom: -40px;
        font-family: 'Barlow', sans-serif;
        font-weight: 700;
        color: #343a40;
        letter-spacing: 1px;
        text-transform: uppercase;
        font-size: 0.9rem;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.8; }
        100% { transform: scale(1); opacity: 1; }
    }

    .preloader-hidden {
        opacity: 0;
        visibility: hidden;
    }
</style>

<div id="preloader">
    <div class="loader-container">
        <div class="loader-ring"></div>
        <i class="fas fa-hard-hat loader-icon"></i>
        <div class="loader-text">SteelCity</div>
    </div>
</div>

<script>
    window.addEventListener('load', function() {
        const preloader = document.getElementById('preloader');
        setTimeout(() => {
            preloader.classList.add('preloader-hidden');
        }, 500);
    });
</script>

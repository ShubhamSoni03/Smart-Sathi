@extends('dashboard.layout')

@section('title', 'My Crops — Crop Guidance')

@section('content')

<div class="my-crops-page">

    {{-- HEADER --}}
    <div class="mc-header">

        <div>
            <p class="mc-breadcrumb">
                Dashboard / <strong>My Crops</strong>
            </p>

            <h1 class="mc-title">
                Smart Crop Management
            </h1>

            <p class="mc-subtitle">
                Manage your fields, monitor crop growth, and use AI-powered disease detection.
            </p>
        </div>

        <button
            class="mc-add-btn"
            onclick="document.getElementById('addCropModal').classList.add('show-modal')"
        >
            + Add Crop
        </button>

    </div>

    {{-- TOP GRID --}}
    <div class="mc-top-grid">

        {{-- LEFT --}}
        <div class="mc-left">

            {{-- CROP GRID --}}
            <div class="mc-crops-grid">

                @forelse($crops as $crop)

                <div class="mc-crop-card">

                    <div class="mc-crop-image">

                        @if($crop->crop_image)

                        <img
                            src="{{ asset('storage/' . $crop->crop_image) }}"
                            alt="{{ $crop->crop_name }}"
                        >

                        @else

                        <img
                            src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=1200"
                            alt="Crop"
                        >

                        @endif

                        <div class="mc-crop-overlay"></div>

                        <div class="mc-crop-badge">
                            {{ $crop->growth_stage ?? 'Growing' }}
                        </div>

                    </div>

                    <div class="mc-crop-content">

                        <div class="mc-crop-top">

                            <div>
                                <h3>{{ $crop->crop_name }}</h3>

                                <p>
                                    {{ $crop->field_name ?? 'No Field Name' }}
                                </p>
                            </div>

                            <div class="mc-health-badge">
                                Healthy
                            </div>

                        </div>

                        <div class="mc-crop-meta">

                            <div class="mc-meta-item">
                                <span>Sowing Date</span>
                                <strong>
                                    {{ \Carbon\Carbon::parse($crop->sowing_date)->format('d M Y') }}
                                </strong>
                            </div>

                            <div class="mc-meta-item">
                                <span>Harvest</span>
                                <strong>
                                    {{ $crop->expected_harvest_date
                                        ? \Carbon\Carbon::parse($crop->expected_harvest_date)->format('d M Y')
                                        : 'N/A'
                                    }}
                                </strong>
                            </div>

                        </div>

                        <div class="mc-progress-wrap">

                            <div class="mc-progress-head">
                                <span>Growth Progress</span>
                                <span>72%</span>
                            </div>

                            <div class="mc-progress">
                                <div class="mc-progress-fill"></div>
                            </div>

                        </div>

                    </div>

                </div>

                @empty

                <div class="mc-empty">

                    <h3>No Crops Added Yet</h3>

                    <p>
                        Add your first crop to start monitoring farm intelligence.
                    </p>

                </div>

                @endforelse

            </div>

        </div>

      {{-- RIGHT SIDEBAR --}}
<div class="mc-right">

    {{-- AI CHATBOT --}}
    <div class="mc-ai-chat-card">

        <div class="mc-chat-header">

            <div>
                <p class="mc-chat-small">
                    AI Powered Farming Assistant
                </p>

                <h3>
                    Crop Guidance AI
                </h3>
            </div>
        </div>

        {{-- CHAT MESSAGES --}}
        <div class="mc-chat-messages">

            @forelse($chats as $chat)

                {{-- USER MESSAGE --}}
                <div class="mc-chat-row mc-chat-row-user">

                    <div class="mc-chat-bubble mc-chat-user">

                        <p>
                            {{ $chat->message }}
                        </p>

                        @if($chat->image)

                            <img
                                src="{{ asset('storage/' . $chat->image) }}"
                                class="mc-chat-image"
                            >

                        @endif

                    </div>

                </div>

                {{-- AI MESSAGE --}}
                <div class="mc-chat-row">

                    <div class="mc-chat-bubble mc-chat-ai">

                        {!! nl2br(e($chat->response)) !!}

                    </div>

                </div>

            @empty

                <div class="mc-empty-chat">

                    <div class="mc-empty-icon">
                        🌱
                    </div>

                    <h4>
                        Start AI Crop Conversation
                    </h4>

                    <p>
                        Upload crop images or ask questions like:
                    </p>

                    <ul>
                        <li>Why are my wheat leaves turning yellow?</li>
                        <li>Suggest fertilizer for rice crops.</li>
                        <li>Detect disease from uploaded image.</li>
                    </ul>

                </div>

            @endforelse

        </div>

        {{-- CHAT INPUT --}}
       <form
    id="aiChatForm"
    action="{{ route('crop.analyze') }}"
    method="POST"
    enctype="multipart/form-data"
    class="mc-chat-form"
>

            @csrf

           <textarea
    name="message"
    id="chatMessage"
    placeholder="Ask anything about your crops..."
    required
></textarea>

            <div class="mc-chat-bottom">

                <label class="mc-upload-trigger">

                    📷 Upload

                    <input
                        type="file"
                        name="crop_image"
                        hidden
                    >

                </label>

                <button type="submit">
                    Send Message
                </button>

            </div>

        </form>

    </div>

    {{-- SOIL CARD --}}
    <div class="mc-soil-card">

        <h3>
            Soil Nutrients
        </h3>

        <div class="mc-soil-grid">

            <div class="mc-soil-item">
                <div class="mc-ring mc-ring-green">
                    75%
                </div>

                <p>Nitrogen</p>
            </div>

            <div class="mc-soil-item">
                <div class="mc-ring mc-ring-light">
                    60%
                </div>

                <p>Phosphorus</p>
            </div>

            <div class="mc-soil-item">
                <div class="mc-ring mc-ring-orange">
                    35%
                </div>

                <p>Potash</p>
            </div>

        </div>

    </div>

    {{-- WEATHER --}}
    <div class="mc-weather-card">

        <div class="mc-weather-item">
            <span>☀️ Sunlight</span>
            <strong>8.5 hrs/day</strong>
        </div>

        <div class="mc-weather-item">
            <span>💧 Humidity</span>
            <strong>64%</strong>
        </div>

    </div>

</div>

            {{-- TIMELINE --}}
            <div class="mc-timeline-card">

                <h3>
                    Crop Lifecycle
                </h3>

                <div class="mc-timeline">

                    <div class="mc-timeline-track"></div>

                    <div class="mc-timeline-progress"></div>

                    <div class="mc-timeline-steps">

                        <div class="active">
                            <div></div>
                            <span>Seed</span>
                        </div>

                        <div class="active">
                            <div></div>
                            <span>Growth</span>
                        </div>

                        <div class="current">
                            <div></div>
                            <span>Flowering</span>
                        </div>

                        <div>
                            <div></div>
                            <span>Harvest</span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- ADD CROP MODAL --}}
<div
    class="mc-modal"
    id="addCropModal"
>

    <div class="mc-modal-box">

        <div class="mc-modal-head">

            <h2>Add New Crop</h2>

            <button
                onclick="document.getElementById('addCropModal').classList.remove('show-modal')"
            >
                ✕
            </button>

        </div>

        <form
            action="{{ route('crops.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            <div class="mc-form-grid">

                <div class="mc-field">
                    <label>Crop Name</label>

                    <input
                        type="text"
                        name="crop_name"
                        required
                    >
                </div>

                <div class="mc-field">
                    <label>Field Name</label>

                    <input
                        type="text"
                        name="field_name"
                    >
                </div>

                <div class="mc-field">
                    <label>Sowing Date</label>

                    <input
                        type="date"
                        name="sowing_date"
                        required
                    >
                </div>

                <div class="mc-field">
                    <label>Expected Harvest</label>

                    <input
                        type="date"
                        name="expected_harvest_date"
                    >
                </div>

                <div class="mc-field">
                    <label>Growth Stage</label>

                    <select name="growth_stage">

                        <option value="Seedling">Seedling</option>

                        <option value="Vegetative">Vegetative</option>

                        <option value="Flowering">Flowering</option>

                        <option value="Harvesting">Harvesting</option>

                    </select>
                </div>

                <div class="mc-field">
                    <label>Crop Image</label>

                    <input
                        type="file"
                        name="crop_image"
                    >
                </div>

            </div>

            <div class="mc-field">
                <label>Notes</label>

                <textarea
                    name="notes"
                    rows="4"
                ></textarea>
            </div>

            <button
                type="submit"
                class="mc-submit-btn"
            >
                Save Crop
            </button>

        </form>

    </div>

</div>

<style>

.my-crops-page{
    padding:24px;
    font-family:'Outfit',sans-serif;
}

.mc-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    margin-bottom:28px;
    gap:20px;
}

.mc-breadcrumb{
    font-size:.75rem;
    color:#8b8b8b;
    margin-bottom:6px;
}

.mc-title{
    font-size:2rem;
    font-weight:800;
    margin:0;
}

.mc-subtitle{
    color:#8b8b8b;
    margin-top:8px;
}

.mc-add-btn{
    background:#556B2F;
    color:white;
    border:none;
    border-radius:16px;
    padding:14px 22px;
    font-weight:700;
    cursor:pointer;
}

.mc-top-grid{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:24px;
}

.mc-crops-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.mc-crop-card{
    background:white;
    border-radius:24px;
    overflow:hidden;
    border:1px solid rgba(0,0,0,0.05);
    box-shadow:0 4px 20px rgba(0,0,0,0.04);
}

.mc-crop-image{
    position:relative;
    height:220px;
}

.mc-crop-image img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.mc-crop-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(to top, rgba(0,0,0,0.5), transparent);
}

.mc-crop-badge{
    position:absolute;
    top:16px;
    right:16px;
    background:white;
    padding:6px 12px;
    border-radius:999px;
    font-size:.7rem;
    font-weight:700;
}

.mc-crop-content{
    padding:20px;
}

.mc-crop-top{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
}

.mc-crop-top h3{
    margin:0;
    font-size:1.2rem;
}

.mc-crop-top p{
    margin-top:4px;
    color:#8b8b8b;
    font-size:.8rem;
}

.mc-health-badge{
    background:#e8f7e8;
    color:#2d7a2d;
    padding:6px 10px;
    border-radius:999px;
    font-size:.7rem;
    font-weight:700;
}

.mc-crop-meta{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px;
    margin-top:20px;
}

.mc-meta-item span{
    display:block;
    color:#8b8b8b;
    font-size:.75rem;
}

.mc-meta-item strong{
    font-size:.85rem;
}

.mc-progress-wrap{
    margin-top:20px;
}

.mc-progress-head{
    display:flex;
    justify-content:space-between;
    margin-bottom:8px;
    font-size:.8rem;
}

.mc-progress{
    height:8px;
    background:#ececec;
    border-radius:999px;
    overflow:hidden;
}

.mc-progress-fill{
    width:72%;
    height:100%;
    background:linear-gradient(90deg,#7A9B57,#556B2F);
}

.mc-right{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.mc-ai-card,
.mc-soil-card,
.mc-weather-card,
.mc-timeline-card{
    background:white;
    border-radius:24px;
    padding:24px;
    border:1px solid rgba(0,0,0,0.05);
    box-shadow:0 4px 20px rgba(0,0,0,0.04);
}

.mc-ai-header{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
}

.mc-ai-label{
    color:#8b8b8b;
    font-size:.75rem;
}

.mc-ai-icon{
    width:50px;
    height:50px;
    border-radius:16px;
    background:#556B2F;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1.2rem;
}

.mc-upload-box{
    border:2px dashed #d8d8d8;
    border-radius:18px;
    padding:28px;
    text-align:center;
}

.mc-file-input{
    display:none;
}

.mc-upload-box label{
    cursor:pointer;
}

.mc-upload-box span{
    display:block;
    margin-top:12px;
    font-weight:700;
}

.mc-upload-box small{
    color:#8b8b8b;
}

.mc-ai-btn,
.mc-submit-btn{
    width:100%;
    margin-top:18px;
    border:none;
    background:#556B2F;
    color:white;
    padding:14px;
    border-radius:14px;
    font-weight:700;
    cursor:pointer;
}

/* =========================================
   AI CHAT
========================================= */

.mc-ai-chat-card{
    background:white;
    border-radius:28px;
    border:1px solid rgba(0,0,0,0.05);
    overflow:hidden;
    box-shadow:0 4px 24px rgba(0,0,0,0.05);
}

.mc-chat-header{
    padding:22px 24px;
    border-bottom:1px solid rgba(0,0,0,0.05);
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.mc-chat-small{
    font-size:.7rem;
    color:#8b8b8b;
    margin:0 0 4px;
}

.mc-chat-header h3{
    margin:0;
    font-size:1.1rem;
    font-weight:800;
}

.mc-chat-badge{
    background:#556B2F;
    color:white;
    padding:8px 14px;
    border-radius:999px;
    font-size:.7rem;
    font-weight:700;
}

.mc-chat-messages{
    height:500px;
    overflow-y:auto;
    padding:24px;
    background:#f8f8f5;
    display:flex;
    flex-direction:column;
    gap:16px;
    scroll-behavior:smooth;
}

.mc-chat-row{
    display:flex;
}

.mc-chat-row-user{
    justify-content:flex-end;
}

.mc-chat-bubble{
    max-width:85%;
    padding:16px;
    border-radius:20px;
    font-size:.9rem;
    line-height:1.7;
}

.mc-chat-user{
    background:#556B2F;
    color:white;
    border-bottom-right-radius:6px;
}

.mc-chat-ai{
    background:white;
    color:#333;
    border:1px solid rgba(0,0,0,0.05);
    border-bottom-left-radius:6px;
}

.mc-chat-image{
    width:100%;
    border-radius:14px;
    margin-top:12px;
}

.mc-chat-form{
    padding:20px;
    border-top:1px solid rgba(0,0,0,0.05);
    background:white;
}

.mc-chat-form textarea{
    width:100%;
    resize:none;
    height:90px;
    border:none;
    background:#f5f5f5;
    border-radius:18px;
    padding:16px;
    font-family:inherit;
    font-size:.9rem;
    outline:none;
}

.mc-chat-bottom{
    margin-top:14px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.mc-upload-trigger{
    background:#f2f2f2;
    padding:10px 16px;
    border-radius:14px;
    cursor:pointer;
    font-size:.8rem;
    font-weight:700;
}

.mc-chat-bottom button{
    background:#556B2F;
    color:white;
    border:none;
    border-radius:14px;
    padding:12px 22px;
    font-weight:700;
    cursor:pointer;
}

.mc-empty-chat{
    text-align:center;
    padding:40px 20px;
}

.mc-empty-icon{
    font-size:3rem;
    margin-bottom:14px;
}

.mc-empty-chat h4{
    margin:0 0 10px;
}

.mc-empty-chat p{
    color:#777;
    margin-bottom:10px;
}

.mc-empty-chat ul{
    text-align:left;
    display:inline-block;
    color:#666;
    font-size:.85rem;
    line-height:1.8;
}

.mc-soil-grid{
    display:flex;
    justify-content:space-between;
    margin-top:20px;
}

.mc-soil-item{
    text-align:center;
}

.mc-ring{
    width:80px;
    height:80px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:800;
    margin:auto;
}

.mc-ring-green{
    border:8px solid #556B2F;
}

.mc-ring-light{
    border:8px solid #7A9B57;
}

.mc-ring-orange{
    border:8px solid #f59e0b;
}

.mc-weather-item{
    display:flex;
    justify-content:space-between;
    padding:10px 0;
}

.mc-timeline{
    position:relative;
    margin-top:30px;
}

.mc-timeline-track{
    height:4px;
    background:#e5e7eb;
    border-radius:999px;
}

.mc-timeline-progress{
    position:absolute;
    top:0;
    left:0;
    width:66%;
    height:4px;
    background:#556B2F;
    border-radius:999px;
}

.mc-timeline-steps{
    display:flex;
    justify-content:space-between;
    margin-top:20px;
}

.mc-timeline-steps div{
    text-align:center;
    position:relative;
}

.mc-timeline-steps div div{
    width:18px;
    height:18px;
    border-radius:50%;
    background:#d1d5db;
    margin:auto;
    margin-bottom:8px;
}

.mc-timeline-steps .active div{
    background:#556B2F;
}

.mc-timeline-steps .current div{
    background:#556B2F;
    box-shadow:0 0 0 6px rgba(85,107,47,0.15);
}

.mc-timeline-steps span{
    font-size:.75rem;
}

.mc-modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.5);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:999;
}

.show-modal{
    display:flex;
}

.mc-modal-box{
    width:700px;
    background:white;
    border-radius:28px;
    padding:28px;
}

.mc-modal-head{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:24px;
}

.mc-modal-head button{
    border:none;
    background:none;
    font-size:1.2rem;
    cursor:pointer;
}

.mc-form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px;
}

.mc-field{
    margin-bottom:18px;
}

.mc-field label{
    display:block;
    font-size:.75rem;
    margin-bottom:8px;
    font-weight:700;
}

.mc-field input,
.mc-field select,
.mc-field textarea{
    width:100%;
    border:1px solid #ddd;
    border-radius:14px;
    padding:14px;
    font-family:inherit;
}

.mc-empty{
    background:white;
    padding:60px;
    border-radius:24px;
    text-align:center;
    grid-column:1/-1;
}

@media(max-width:1024px){

    .mc-top-grid{
        grid-template-columns:1fr;
    }

}

@media(max-width:768px){

    .mc-crops-grid{
        grid-template-columns:1fr;
    }

    .mc-form-grid{
        grid-template-columns:1fr;
    }

}

.mc-ai-result{
    background:white;
    border-radius:24px;
    padding:24px;
    border:1px solid rgba(0,0,0,0.05);
    box-shadow:0 4px 20px rgba(0,0,0,0.04);
}

.mc-ai-result-head{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.mc-ai-result-head p{
    font-size:.75rem;
    color:#8b8b8b;
    margin:0 0 4px;
}

.mc-ai-result-head h3{
    margin:0;
}

.mc-ai-status{
    background:#e8f7e8;
    color:#2d7a2d;
    padding:8px 14px;
    border-radius:999px;
    font-size:.75rem;
    font-weight:700;
}

.mc-ai-result-body{
    white-space:pre-wrap;
    line-height:1.8;
    font-size:.9rem;
    color:#444;
}

</style>
<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('aiChatForm');
    const textarea = document.getElementById('chatMessage');
    const chatBox = document.querySelector('.mc-chat-messages');

    /*
    |--------------------------------------------------------------------------
    | AUTO SCROLL TO BOTTOM
    |--------------------------------------------------------------------------
    */

    function scrollToBottom() {

        if (chatBox) {

            chatBox.scrollTop = chatBox.scrollHeight;
        }
    }

    scrollToBottom();

    /*
    |--------------------------------------------------------------------------
    | SEND WITH ENTER KEY
    |--------------------------------------------------------------------------
    */

    textarea.addEventListener('keydown', function (e) {

        if (e.key === 'Enter' && !e.shiftKey) {

            e.preventDefault();

            form.dispatchEvent(
                new Event('submit', {
                    cancelable: true,
                    bubbles: true
                })
            );
        }
    });

    /*
    |--------------------------------------------------------------------------
    | AJAX SUBMIT
    |--------------------------------------------------------------------------
    */

    form.addEventListener('submit', async function (e) {

        e.preventDefault();

        const formData = new FormData(form);

        try {

            const response = await fetch(form.action, {

                method: 'POST',

                headers: {
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content'),

                    'Accept': 'application/json'
                },

                body: formData
            });

            if (!response.ok) {

                throw new Error('Server Error');
            }

            /*
            |--------------------------------------------------------------------------
            | KEEP INPUT FOCUSED
            |--------------------------------------------------------------------------
            */

            textarea.value = '';

            textarea.focus();

            /*
            |--------------------------------------------------------------------------
            | FAST RELOAD WITHOUT LOSING POSITION
            |--------------------------------------------------------------------------
            */

            window.location.reload();

        } catch (error) {

            console.error(error);

            alert('Failed to send message.');
        }
    });

});
</script>

@endsection
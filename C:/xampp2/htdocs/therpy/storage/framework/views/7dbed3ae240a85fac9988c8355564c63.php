

<?php $__env->startSection('title', 'Well Mindly – For the moments you can\'t explain to anyone'); ?>

<?php $__env->startSection('metadata'); ?>

    <style>



        /* Animated Background Blobs */
        .blob{
            position:absolute;
            border-radius:50%;
            filter:blur(80px);
            opacity:0.35;
            animation: blobFloat 8s ease-in-out infinite;
        }

        .blob-1{
            width:400px;
            height:400px;
            background: linear-gradient(135deg, #ff6b9d, #ff8fab);
            top:-80px;
            left:-80px;
            animation-delay:0s;
        }

        .blob-2{
            width:350px;
            height:350px;
            background: linear-gradient(135deg, #00d4aa, #40e0d0);
            bottom:-60px;
            right:-60px;
            animation-delay:2s;
        }

        .blob-3{
            width:300px;
            height:300px;
            background: linear-gradient(135deg, #7fffd4, #20b2aa);
            top:50%;
            left:50%;
            transform:translate(-50%, -50%);
            animation-delay:4s;
            opacity:0.2;
        }

        .blob-4{
            width:250px;
            height:250px;
            background: linear-gradient(135deg, #2e8b57, #3cb371);
            bottom:20%;
            left:10%;
            animation-delay:1s;
        }

        .blob-5{
            width:200px;
            height:200px;
            background: linear-gradient(135deg, #ff69b4, #da70d6);
            top:20%;
            right:15%;
            animation-delay:3s;
        }

        @keyframes blobFloat{
            0%, 100%{
                transform:translate(0, 0) scale(1);
            }
            25%{
                transform:translate(30px, -30px) scale(1.1);
            }
            50%{
                transform:translate(-20px, 20px) scale(0.95);
            }
            75%{
                transform:translate(20px, 10px) scale(1.05);
            }
        }

        /* Floating Particles */
        .particles{
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:100%;
            overflow:hidden;
            z-index:1;
            pointer-events:none;
        }

        .particle{
            position:absolute;
            border-radius:50%;
            opacity:0.4;
            animation: particleFloat linear infinite;
        }

        @keyframes particleFloat{
            0%{
                transform:translateY(100vh) scale(0);
                opacity:0;
            }
            10%{
                opacity:0.6;
            }
            90%{
                opacity:0.4;
            }
            100%{
                transform:translateY(-10vh) scale(1);
                opacity:0;
            }
        }

        .card{
            position:relative;
            width:90%;
            max-width:650px;
			margin: 15px auto;
            background: rgba(10, 22, 40, 0.45);
            backdrop-filter:blur(25px);
            -webkit-backdrop-filter:blur(25px);
            border:1px solid rgba(255,255,255,0.12);
            border-radius:30px;
            padding:60px 45px;
            text-align:center;
            color:#fff;
            box-shadow:
                0 20px 60px rgba(0,0,0,0.4),
                0 0 0 1px rgba(255,255,255,0.05) inset,
                0 0 80px rgba(0, 212, 170, 0.1) inset;
            animation:float 4s ease-in-out infinite;
            overflow:hidden;
        }

        .card::before{
            content:'';
            position:absolute;
            top:-50%;
            left:-50%;
            width:200%;
            height:200%;
            background: conic-gradient(
                from 0deg,
                transparent 0%,
                rgba(255, 107, 157, 0.03) 25%,
                transparent 50%,
                rgba(0, 212, 170, 0.03) 75%,
                transparent 100%
            );
            animation:rotate 15s linear infinite;
            pointer-events:none;
        }

        @keyframes rotate{
            0%{
                transform:rotate(0deg);
            }
            100%{
                transform:rotate(360deg);
            }
        }

        @keyframes float{
            0%{
                transform:translateY(0px);
            }
            50%{
                transform:translateY(-10px);
            }
            100%{
                transform:translateY(0px);
            }
        }

        .lock-wrapper{
            position:relative;
            display:inline-block;
            margin-bottom:20px;
        }

        .lock-icon{
            font-size:65px;
            position:relative;
            z-index:1;
            filter:drop-shadow(0 0 20px rgba(255, 107, 157, 0.5));
            animation:lockPulse 3s ease-in-out infinite;
        }

        @keyframes lockPulse{
            0%, 100%{
                transform:scale(1);
                filter:drop-shadow(0 0 20px rgba(255, 107, 157, 0.5));
            }
            50%{
                transform:scale(1.1);
                filter:drop-shadow(0 0 35px rgba(255, 107, 157, 0.8));
            }
        }

        .lock-glow{
            position:absolute;
            top:50%;
            left:50%;
            transform:translate(-50%, -50%);
            width:120px;
            height:120px;
            border-radius:50%;
            background: radial-gradient(circle, rgba(255, 107, 157, 0.2), transparent 70%);
            animation:glowPulse 3s ease-in-out infinite;
        }

        @keyframes glowPulse{
            0%, 100%{
                transform:translate(-50%, -50%) scale(1);
                opacity:0.6;
            }
            50%{
                transform:translate(-50%, -50%) scale(1.3);
                opacity:1;
            }
        }

        .error-code{
            font-size:130px;
            font-weight:800;
            line-height:1;
            margin-bottom:10px;
            background: linear-gradient(135deg, #ff6b9d, #40e0d0, #7fffd4, #ff69b4);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text;
            text-shadow:none;
            filter:drop-shadow(0 5px 15px rgba(0,0,0,0.3));
            animation:textShine 4s ease-in-out infinite;
            background-size:300% 300%;
        }

        @keyframes textShine{
            0%, 100%{
                background-position:0% 50%;
            }
            50%{
                background-position:100% 50%;
            }
        }

        .title{
            font-size:36px;
            font-weight:700;
            margin-bottom:20px;
            color:#fff;
            text-shadow:0 2px 10px rgba(0,0,0,0.3);
        }

        .dividerad{
            width:80px;
            height:3px;
            background: linear-gradient(90deg, #ff6b9d, #40e0d0, #7fffd4);
            margin:0 auto 25px auto;
            border-radius:2px;
            animation:dividerExpand 3s ease-in-out infinite;
        }

        @keyframes dividerExpand{
            0%, 100%{
                width:80px;
                opacity:0.8;
            }
            50%{
                width:120px;
                opacity:1;
            }
        }

        .message{
            font-size:17px;
            line-height:1.9;
            color:rgba(255,255,255,0.85);
            margin-bottom:40px;
            max-width:500px;
            margin-left:auto;
            margin-right:auto;
        }

        .btn-group{
            display:flex;
            gap:15px;
            justify-content:center;
            flex-wrap:wrap;
        }

        .btn{
            display:inline-flex;
            align-items:center;
            gap:10px;
            padding:16px 34px;
            border-radius:50px;
            text-decoration:none;
            font-weight:600;
            font-size:16px;
            transition:all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow:0 10px 30px rgba(0,0,0,0.25);
            position:relative;
            overflow:hidden;
            border:none;
            cursor:pointer;
        }

        .btn-primary{
            background: linear-gradient(135deg, #ff6b9d, #ff8fab);
            color:#fff;
        }

        .btn-primary::before{
            content:'';
            position:absolute;
            top:0;
            left:-100%;
            width:100%;
            height:100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition:left 0.5s;
        }

        .btn-primary:hover::before{
            left:100%;
        }

        .btn-primary:hover{
            transform:translateY(-4px) scale(1.05);
            box-shadow:0 15px 40px rgba(255, 107, 157, 0.4);
        }

        .btn-secondary{
            background: transparent;
            color:#fff;
            border:2px solid rgba(255,255,255,0.3);
        }

        .btn-secondary:hover{
            background: rgba(255,255,255,0.1);
            border-color:rgba(64, 224, 208, 0.6);
            transform:translateY(-4px) scale(1.05);
            box-shadow:0 15px 40px rgba(64, 224, 208, 0.2);
        }

        .status-dots{
            display:flex;
            gap:8px;
            justify-content:center;
            margin-top:30px;
        }

        .status-dot{
            width:8px;
            height:8px;
            border-radius:50%;
            animation:dotPulse 2s ease-in-out infinite;
        }

        .status-dot:nth-child(1){
            background:#ff6b9d;
            animation-delay:0s;
        }

        .status-dot:nth-child(2){
            background:#40e0d0;
            animation-delay:0.3s;
        }

        .status-dot:nth-child(3){
            background:#7fffd4;
            animation-delay:0.6s;
        }

        .status-dot:nth-child(4){
            background:#2e8b57;
            animation-delay:0.9s;
        }

        .status-dot:nth-child(5){
            background:#ff69b4;
            animation-delay:1.2s;
        }

        @keyframes dotPulse{
            0%, 100%{
                transform:scale(1);
                opacity:0.6;
            }
            50%{
                transform:scale(1.5);
                opacity:1;
            }
        }

        @media(max-width:600px){

            .card{
                padding:45px 25px;
            }

            .error-code{
                font-size:90px;
            }

            .title{
                font-size:28px;
            }

            .message{
                font-size:15px;
            }

            .btn{
                padding:14px 28px;
                font-size:14px;
            }

        }

    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <!-- Animated Background Blobs -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
    <div class="blob blob-4"></div>
    <div class="blob blob-5"></div>

    <!-- Floating Particles -->
    <div class="particles" id="particles"></div>

    <div class="card">

        <div class="lock-wrapper">
            <div class="lock-glow"></div>
            <div class="lock-icon">🔒</div>
        </div>

        <div class="error-code">403</div>

        <div class="title">Access Forbidden</div>

        <div class="dividerad"></div>

        <div class="message">
            <?php echo e('Sorry, you are not authorized to access this page. Please return to the homepage or login with the correct account.'); ?>

        </div>

        <div class="btn-group">
            <a href="<?php echo e(route('wellmindly')); ?>" class="btn btn-primary">
                <span>⬅</span> Back To Home
            </a>
            <a href="<?php echo e(route('logout')); ?>" class="btn btn-secondary">
                <span>🔑</span> Logout
            </a>
        </div>

        <div class="status-dots"> 
            <div class="status-dot"></div>
            <div class="status-dot"></div>
            <div class="status-dot"></div>
            <div class="status-dot"></div>
            <div class="status-dot"></div>
        </div>

    </div>

    <script>
        // Generate floating particles
        const particlesContainer = document.getElementById('particles');
        const colors = ['#ff6b9d', '#40e0d0', '#7fffd4', '#2e8b57', '#ff69b4', '#00d4aa'];

        for(let i = 0; i < 30; i++){
            const particle = document.createElement('div');
            particle.className = 'particle';
            const size = Math.random() * 6 + 2;
            particle.style.width = size + 'px';
            particle.style.height = size + 'px';
            particle.style.background = colors[Math.floor(Math.random() * colors.length)];
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDuration = (Math.random() * 10 + 8) + 's';
            particle.style.animationDelay = (Math.random() * 5) + 's';
            particlesContainer.appendChild(particle);
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/szw8rj780czy/public_html/erp.wellmindly.com/resources/views/errors/403.blade.php ENDPATH**/ ?>
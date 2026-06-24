<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dejar una Reseña · TeloHago</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { min-height: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: #F4F5F9;
            color: #0D0F1A;
            display: flex;
            justify-content: center;
            padding: 2.5rem 1rem 3rem;
        }

        #review-shell {
            width: 100%;
            max-width: 540px;
        }

        .rv-header {
            text-align: center;
            margin-bottom: 1.8rem;
        }

        .rv-header__badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: #FFF8E7;
            border: 1.5px solid #FFD166;
            border-radius: 999px;
            padding: .35rem .8rem;
            font-size: .72rem;
            font-weight: 700;
            color: #F4A200;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: .8rem;
        }

        .rv-header h1 {
            font-size: 1.85rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: .35rem;
        }

        .rv-header p {
            color: #8A90A6;
            font-size: .94rem;
            line-height: 1.6;
        }

        .job-card {
            background: #FFFFFF;
            border: 1.5px solid rgba(0,0,0,.07);
            border-radius: 22px;
            padding: 1.15rem 1.2rem;
            display: flex;
            gap: 1rem;
            align-items: flex-start;
            margin-bottom: 1.4rem;
            box-shadow: 0 10px 28px rgba(0,0,0,.06);
        }

        .job-card__avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #5B4BFF 0%, #7C6EFF 100%);
            color: white;
            font-weight: 800;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .job-card__name {
            font-size: .95rem;
            font-weight: 700;
            margin-bottom: .25rem;
        }

        .job-card__tag {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .3rem .65rem;
            background: #EEF0FD;
            color: #4F46E5;
            border-radius: 999px;
            font-size: .76rem;
            font-weight: 700;
            margin-bottom: .35rem;
        }

        .job-card__desc {
            color: #6B7280;
            font-size: .82rem;
            line-height: 1.6;
        }

        .form-card {
            background: #FFFFFF;
            border: 1.5px solid rgba(0,0,0,.07);
            border-radius: 26px;
            padding: 2rem;
            box-shadow: 0 18px 50px rgba(0,0,0,.08);
            margin-bottom: 1.25rem;
        }

        .field {
            margin-bottom: 1.6rem;
        }

        .field:last-child { margin-bottom: 0; }

        .field__label {
            display: flex;
            align-items: center;
            gap: .3rem;
            font-size: .78rem;
            font-weight: 700;
            color: #3D4155;
            margin-bottom: .7rem;
            letter-spacing: .03em;
            text-transform: uppercase;
        }

        .field__label .req { color: #F43F5E; }

        .stars-row {
            display: flex;
            flex-direction: row-reverse;
            gap: .22rem;
            width: fit-content;
        }

        .stars-row input[type="radio"] { display: none; }

        .stars-row label {
            font-size: 2.4rem;
            cursor: pointer;
            color: #DDE1EE;
            transition: color .14s ease, transform .14s ease;
            user-select: none;
            line-height: 1;
        }

        .stars-row label:hover,
        .stars-row label:hover ~ label {
            color: #FFD166;
            transform: scale(1.15) rotate(-3deg);
        }

        .stars-row input:checked ~ label {
            color: #F4A200;
        }

        .stars-row input:checked + label { animation: starPop .25s ease; }

        @keyframes starPop {
            0% { transform: scale(1.35); }
            60% { transform: scale(.92); }
            100% { transform: scale(1); }
        }

        .stars-hint {
            margin-top: .6rem;
            font-size: .82rem;
            color: #8A90A6;
            min-height: 1.2em;
            transition: color .2s;
        }

        .stars-hint.filled { color: #F4A200; }

        .rv-textarea {
            width: 100%;
            min-height: 140px;
            border: 1.5px solid #E4E6F0;
            background: #FAFBFE;
            border-radius: 16px;
            padding: 1rem 1.05rem;
            font-family: inherit;
            font-size: .95rem;
            color: #0D0F1A;
            line-height: 1.65;
            outline: none;
            transition: border-color .18s, box-shadow .18s;
        }

        .rv-textarea::placeholder { color: #B8BCCC; }

        .rv-textarea:focus {
            border-color: #5B4BFF;
            box-shadow: 0 0 0 4px rgba(91,75,255,.12);
            background: #ffffff;
        }

        .char-bar-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: .7rem;
            gap: .75rem;
        }

        .char-bar {
            flex: 1;
            height: 4px;
            background: #E4E6F0;
            border-radius: 999px;
            overflow: hidden;
        }

        .char-bar__fill {
            width: 0;
            height: 100%;
            background: #5B4BFF;
            border-radius: 999px;
            transition: width .2s ease;
        }

        .char-num {
            font-size: .8rem;
            color: #6B7280;
            white-space: nowrap;
        }

        .rv-divider {
            height: 1px;
            background: rgba(13,15,26,.08);
            margin: 1.75rem 0;
        }

        .rv-actions {
            display: flex;
            gap: .85rem;
            flex-wrap: wrap;
            margin-top: .5rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            border-radius: 14px;
            border: none;
            padding: .78rem 1.5rem;
            font-weight: 700;
            font-size: .92rem;
            cursor: pointer;
            text-decoration: none;
            transition: transform .12s ease, box-shadow .18s ease, background .18s ease;
            min-width: 160px;
        }

        .btn:active { transform: scale(.97); }

        .btn-submit {
            background: linear-gradient(135deg, #5B4BFF 0%, #7C6EFF 100%);
            color: #ffffff;
            box-shadow: 0 10px 24px rgba(91,75,255,.2);
            flex: 1;
        }

        .btn-submit:hover { box-shadow: 0 14px 28px rgba(91,75,255,.25); }

        .btn-cancel {
            background: transparent;
            color: #3D4155;
            border: 1.5px solid #DFE4F5;
        }

        .btn-cancel:hover { background: #F4F5F9; }

        .field-error {
            color: #EF4444;
            font-size: .82rem;
            margin-top: .55rem;
        }

        .tips-card {
            padding: 1.2rem 1.35rem;
            background: linear-gradient(135deg, #F0EEFF 0%, #EEF2FF 100%);
            border: 1px solid #D9D3FF;
            border-radius: 20px;
        }

        .tips-card__title {
            font-size: .82rem;
            color: #5B4BFF;
            font-weight: 800;
            margin-bottom: .85rem;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
        }

        .tips-card__grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .65rem .9rem;
        }

        .tip-item {
            display: flex;
            gap: .45rem;
            align-items: flex-start;
            color: #5B54A8;
            font-size: .83rem;
            line-height: 1.5;
        }

        .tip-dot {
            width: 6px;
            height: 6px;
            background: #7C6EFF;
            border-radius: 999px;
            margin-top: .55rem;
            flex-shrink: 0;
        }

        @media (max-width: 540px) {
            body { padding: 1.5rem .9rem 2.5rem; }
            .form-card { padding: 1.5rem; }
            .rv-actions { flex-direction: column; }
            .btn { width: 100%; min-width: 0; }
            .tips-card__grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div id="review-shell">
        <div class="rv-header">
            <span class="rv-header__badge">Calificación</span>
            <h1>Deja tu reseña</h1>
            <p>Cuéntanos cómo fue el trabajo y ayuda a otros usuarios a elegir mejor.</p>
        </div>

        <div class="job-card">
            <div class="job-card__avatar">{{ strtoupper(substr($solicitud->usuario->nombre ?? 'P', 0, 1)) }}</div>
            <div>
                <div class="job-card__name">{{ $solicitud->usuario->nombre ?? 'Prueba' }} {{ $solicitud->usuario->apellido ?? 'Pérez' }}</div>
                <div class="job-card__tag">🔧 {{ $solicitud->servicio->titulo ?? 'se lava' }}</div>
                @if($solicitud->descripcion_extra)
                    <div class="job-card__desc">{{ $solicitud->descripcion_extra }}</div>
                @endif
            </div>
        </div>

        <form class="form-card" method="POST" action="{{ route('resenas.store-for-application', $solicitud->id_solicitud) }}" id="rvForm" novalidate>
            @csrf
            <input type="hidden" name="id_solicitud" value="{{ $solicitud->id_solicitud }}">

            <div class="field">
                <div class="field__label">Tu calificación <span class="req">*</span></div>
                <div class="stars-row" id="starsRow">
                    @for ($i = 5; $i >= 1; $i--)
                        <input type="radio" name="puntuacion" id="s{{ $i }}" value="{{ $i }}" {{ old('puntuacion') == $i ? 'checked' : '' }}>
                        <label for="s{{ $i }}" aria-label="{{ $i }} estrellas">★</label>
                    @endfor
                </div>
                <div class="stars-hint" id="starsHint">Selecciona una calificación</div>
                @error('puntuacion')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <div class="field__label">Tu comentario <span class="req">*</span></div>
                <textarea class="rv-textarea" name="comentario" id="rvComment" maxlength="1000" placeholder="¿Fue puntual? ¿El trabajo quedó bien? ¿Lo recomendarías? Cuéntanos...">{{ old('comentario') }}</textarea>
                <div class="char-bar-wrap">
                    <div class="char-bar"><div class="char-bar__fill" id="charFill"></div></div>
                    <span class="char-num" id="charNum">0 / 1000</span>
                </div>
                @error('comentario')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="rv-actions">
                <button type="submit" class="btn btn-submit">Enviar Reseña</button>
                <a href="{{ url()->previous() }}" class="btn btn-cancel">Cancelar</a>
            </div>
        </form>

        <div class="tips-card">
            <div class="tips-card__title">Consejos para una reseña útil</div>
            <div class="tips-card__grid">
                <div class="tip-item"><span class="tip-dot"></span>Sé honesto y justo</div>
                <div class="tip-item"><span class="tip-dot"></span>Describe lo que salió bien</div>
                <div class="tip-item"><span class="tip-dot"></span>Menciona si el trabajo fue puntual</div>
                <div class="tip-item"><span class="tip-dot"></span>Ayuda a otros usuarios a tomar la mejor decisión</div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const textarea = document.getElementById('rvComment');
            const charFill = document.getElementById('charFill');
            const charNum = document.getElementById('charNum');
            const starsHint = document.getElementById('starsHint');
            const radios = document.querySelectorAll('input[name="puntuacion"]');
            const ratingLabels = {
                1: 'Muy mala',
                2: 'Regular',
                3: 'Buena',
                4: 'Muy buena',
                5: 'Excelente'
            };

            function updateCounter() {
                const len = textarea.value.length;
                charNum.textContent = `${len} / 1000`;
                const pct = Math.min(len / 10, 100);
                charFill.style.width = pct + '%';
                charFill.style.background = pct > 90 ? '#F43F5E' : pct > 70 ? '#F59E0B' : '#5B4BFF';
            }

            textarea.addEventListener('input', updateCounter);
            updateCounter();

            radios.forEach(radio => {
                radio.addEventListener('change', function () {
                    starsHint.textContent = `${ratingLabels[this.value]} — ${this.value} ${this.value == 1 ? 'estrella' : 'estrellas'}`;
                    starsHint.classList.add('filled');
                });
            });

            const checked = document.querySelector('input[name="puntuacion"]:checked');
            if (checked) {
                starsHint.textContent = `${ratingLabels[checked.value]} — ${checked.value} ${checked.value == 1 ? 'estrella' : 'estrellas'}`;
                starsHint.classList.add('filled');
            }

            document.getElementById('rvForm').addEventListener('submit', function (event) {
                const rating = document.querySelector('input[name="puntuacion"]:checked');
                const comment = textarea.value.trim();
                if (!rating || !comment) {
                    event.preventDefault();
                    if (!rating) {
                        starsHint.textContent = 'Selecciona una calificación';
                        starsHint.style.color = '#F43F5E';
                    }
                    if (!comment) {
                        textarea.style.borderColor = '#F43F5E';
                    }
                }
            });
        })();
    </script>
</body>
</html>

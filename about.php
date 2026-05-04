<?php session_start(); ?>
<!-- Custom CSS and JavaScript -->
<html class="scroll-smooth" lang="en"><head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8"><style>
    .shadow-3d {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1), 0 6px 6px rgba(0, 0, 0, 0.05);
    }
    .shadow-3d-hover {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.1);
    }
    .animate-float {
        animation: float 12s infinite ease-in-out;
    }
    .animate-pulse {
        animation: pulse 8s infinite ease-in-out;
    }
    .animate-fade-in {
        animation: fade-in 1.2s ease-out forwards;
    }
    .animate-slide-up {
        animation: slide-up 1s ease-out forwards;
    }
    .animation-delay-200 {
        animation-delay: 0.2s;
    }
    .animation-delay-400 {
        animation-delay: 0.4s;
    }
    .animation-delay-4000 {
        animation-delay: 4s;
    }
    @keyframes  float {
        0%, 100% {
            transform: translate(0, 0) scale(1);
        }
        25% {
            transform: translate(50px, -50px) scale(1.1);
        }
        50% {
            transform: translate(-50px, 50px) scale(0.9);
        }
        75% {
            transform: translate(40px, 40px) scale(1.05);
        }
    }
    @keyframes  pulse {
        0%, 100% {
            transform: scale(1);
            opacity: 0.2;
        }
        50% {
            transform: scale(1.2);
            opacity: 0.3;
        }
    }
    @keyframes  fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    @keyframes  slide-up {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<!-- Tilt Effect JavaScript -->
<script>
    const tiltCards = document.querySelectorAll('.tilt-card');
    tiltCards.forEach(card => {
        card.addEventListener('mousemove', e => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            const rotateX = y / rect.height * 20;
            const rotateY = -x / rect.width * 20;
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0)';
        });
    });
</script>




    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmers Information & Advisory Support System (FIASS)</title>
    <script src="assets/3.4.17"></script>
    <meta name="csrf-token" content="BYuUL94PiHtNQ6vaqGVHOFem2JFjyFaTGGp6hdEV">
    <link rel="icon" href="assets/logo.png" type="image/png">
    <link href="assets/flowbite.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/all.min.css">
    <link rel="stylesheet" href="assets/swiper-bundle.min.css">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="assets/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/owl.theme.default.min.css">
    <style>
        .scroll-smooth {
            scroll-behavior: smooth;
        }

        @keyframes  blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        @keyframes  spin-slow {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes  reverse-spin {
            0% {
                transform: rotate(360deg);
            }

            100% {
                transform: rotate(0deg);
            }
        }

        .animate-spin-slow {
            animation: spin-slow 20s linear infinite;
        }

        .animate-reverse-spin {
            animation: reverse-spin 25s linear infinite;
        }

        </style>
<style>*, ::before, ::after{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }::backdrop{--tw-border-spacing-x:0;--tw-border-spacing-y:0;--tw-translate-x:0;--tw-translate-y:0;--tw-rotate:0;--tw-skew-x:0;--tw-skew-y:0;--tw-scale-x:1;--tw-scale-y:1;--tw-pan-x: ;--tw-pan-y: ;--tw-pinch-zoom: ;--tw-scroll-snap-strictness:proximity;--tw-gradient-from-position: ;--tw-gradient-via-position: ;--tw-gradient-to-position: ;--tw-ordinal: ;--tw-slashed-zero: ;--tw-numeric-figure: ;--tw-numeric-spacing: ;--tw-numeric-fraction: ;--tw-ring-inset: ;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-color:rgb(59 130 246 / 0.5);--tw-ring-offset-shadow:0 0 #0000;--tw-ring-shadow:0 0 #0000;--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;--tw-blur: ;--tw-brightness: ;--tw-contrast: ;--tw-grayscale: ;--tw-hue-rotate: ;--tw-invert: ;--tw-saturate: ;--tw-sepia: ;--tw-drop-shadow: ;--tw-backdrop-blur: ;--tw-backdrop-brightness: ;--tw-backdrop-contrast: ;--tw-backdrop-grayscale: ;--tw-backdrop-hue-rotate: ;--tw-backdrop-invert: ;--tw-backdrop-opacity: ;--tw-backdrop-saturate: ;--tw-backdrop-sepia: ;--tw-contain-size: ;--tw-contain-layout: ;--tw-contain-paint: ;--tw-contain-style: }/* ! tailwindcss v3.4.17 | MIT License | https://tailwindcss.com */*,::after,::before{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}::after,::before{--tw-content:''}:host,html{line-height:1.5;-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;font-family:Inter, sans-serif;font-feature-settings:normal;font-variation-settings:normal;-webkit-tap-highlight-color:transparent}body{margin:0;line-height:inherit}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,pre,samp{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;font-feature-settings:normal;font-variation-settings:normal;font-size:1em}small{font-size:80%}sub,sup{font-size:75%;line-height:0;position:relative;vertical-align:baseline}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}button,input,optgroup,select,textarea{font-family:inherit;font-feature-settings:inherit;font-variation-settings:inherit;font-size:100%;font-weight:inherit;line-height:inherit;letter-spacing:inherit;color:inherit;margin:0;padding:0}button,select{text-transform:none}button,input:where([type=button]),input:where([type=reset]),input:where([type=submit]){-webkit-appearance:button;background-color:transparent;background-image:none}:-moz-focusring{outline:auto}:-moz-ui-invalid{box-shadow:none}progress{vertical-align:baseline}::-webkit-inner-spin-button,::-webkit-outer-spin-button{height:auto}[type=search]{-webkit-appearance:textfield;outline-offset:-2px}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-file-upload-button{-webkit-appearance:button;font:inherit}summary{display:list-item}blockquote,dd,dl,figure,h1,h2,h3,h4,h5,h6,hr,p,pre{margin:0}fieldset{margin:0;padding:0}legend{padding:0}menu,ol,ul{list-style:none;margin:0;padding:0}dialog{padding:0}textarea{resize:vertical}input::placeholder,textarea::placeholder{opacity:1;color:#9ca3af}[role=button],button{cursor:pointer}:disabled{cursor:default}audio,canvas,embed,iframe,img,object,svg,video{display:block;vertical-align:middle}img,video{max-width:100%;height:auto}[hidden]:where(:not([hidden=until-found])){display:none}.container{width:100%}@media (min-width: 475px){.container{max-width:475px}}@media (min-width: 640px){.container{max-width:640px}}@media (min-width: 768px){.container{max-width:768px}}@media (min-width: 1024px){.container{max-width:1024px}}@media (min-width: 1280px){.container{max-width:1280px}}@media (min-width: 1536px){.container{max-width:1536px}}.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0, 0, 0, 0);white-space:nowrap;border-width:0}.pointer-events-none{pointer-events:none}.absolute{position:absolute}.relative{position:relative}.sticky{position:sticky}.inset-0{inset:0px}.-bottom-1{bottom:-0.25rem}.bottom-0{bottom:0px}.left-0{left:0px}.right-0{right:0px}.top-0{top:0px}.top-10{top:2.5rem}.top-full{top:100%}.z-10{z-index:10}.z-50{z-index:50}.mx-auto{margin-left:auto;margin-right:auto}.mb-12{margin-bottom:3rem}.mb-2{margin-bottom:0.5rem}.mb-20{margin-bottom:5rem}.mb-28{margin-bottom:7rem}.mb-36{margin-bottom:9rem}.mb-4{margin-bottom:1rem}.mb-6{margin-bottom:1.5rem}.mb-8{margin-bottom:2rem}.ml-2{margin-left:0.5rem}.mr-1{margin-right:0.25rem}.mr-2{margin-right:0.5rem}.mr-3{margin-right:0.75rem}.mr-4{margin-right:1rem}.mt-1{margin-top:0.25rem}.mt-12{margin-top:3rem}.mt-36{margin-top:9rem}.mt-4{margin-top:1rem}.block{display:block}.inline-block{display:inline-block}.flex{display:flex}.inline-flex{display:inline-flex}.grid{display:grid}.hidden{display:none}.h-0\.5{height:0.125rem}.h-12{height:3rem}.h-24{height:6rem}.h-4{height:1rem}.h-5{height:1.25rem}.h-52{height:13rem}.h-6{height:1.5rem}.h-64{height:16rem}.h-7{height:1.75rem}.h-8{height:2rem}.h-\[600px\]{height:600px}.h-\[700px\]{height:700px}.h-full{height:100%}.w-1{width:0.25rem}.w-4{width:1rem}.w-5{width:1.25rem}.w-52{width:13rem}.w-6{width:1.5rem}.w-64{width:16rem}.w-7{width:1.75rem}.w-8{width:2rem}.w-\[600px\]{width:600px}.w-\[700px\]{width:700px}.w-full{width:100%}.max-w-3xl{max-width:48rem}.max-w-4xl{max-width:56rem}.max-w-screen-2xl{max-width:1536px}.max-w-screen-xl{max-width:1280px}.flex-shrink-0{flex-shrink:0}.shrink-0{flex-shrink:0}.origin-left{transform-origin:left}.scale-x-0{--tw-scale-x:0;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.transform{transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.grid-cols-1{grid-template-columns:repeat(1, minmax(0, 1fr))}.flex-col{flex-direction:column}.items-start{align-items:flex-start}.items-center{align-items:center}.justify-center{justify-content:center}.justify-between{justify-content:space-between}.gap-12{gap:3rem}.gap-16{gap:4rem}.gap-4{gap:1rem}.space-x-2 > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(0.5rem * var(--tw-space-x-reverse));margin-left:calc(0.5rem * calc(1 - var(--tw-space-x-reverse)))}.space-x-3 > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(0.75rem * var(--tw-space-x-reverse));margin-left:calc(0.75rem * calc(1 - var(--tw-space-x-reverse)))}.space-x-4 > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(1rem * var(--tw-space-x-reverse));margin-left:calc(1rem * calc(1 - var(--tw-space-x-reverse)))}.space-x-6 > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(1.5rem * var(--tw-space-x-reverse));margin-left:calc(1.5rem * calc(1 - var(--tw-space-x-reverse)))}.space-y-12 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(3rem * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(3rem * var(--tw-space-y-reverse))}.space-y-3 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(0.75rem * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(0.75rem * var(--tw-space-y-reverse))}.space-y-6 > :not([hidden]) ~ :not([hidden]){--tw-space-y-reverse:0;margin-top:calc(1.5rem * calc(1 - var(--tw-space-y-reverse)));margin-bottom:calc(1.5rem * var(--tw-space-y-reverse))}.overflow-hidden{overflow:hidden}.scroll-smooth{scroll-behavior:smooth}.whitespace-nowrap{white-space:nowrap}.rounded-3xl{border-radius:1.5rem}.rounded-full{border-radius:9999px}.rounded-lg{border-radius:1rem}.rounded-xl{border-radius:0.75rem}.border{border-width:1px}.border-4{border-width:4px}.border-b{border-bottom-width:1px}.border-t{border-top-width:1px}.border-gray-200{--tw-border-opacity:1;border-color:rgb(229 231 235 / var(--tw-border-opacity, 1))}.border-gray-400{--tw-border-opacity:1;border-color:rgb(156 163 175 / var(--tw-border-opacity, 1))}.border-gray-600{--tw-border-opacity:1;border-color:rgb(75 85 99 / var(--tw-border-opacity, 1))}.border-green-600{--tw-border-opacity:1;border-color:rgb(22 163 74 / var(--tw-border-opacity, 1))}.border-green-700{--tw-border-opacity:1;border-color:rgb(21 128 61 / var(--tw-border-opacity, 1))}.bg-gray-800{--tw-bg-opacity:1;background-color:rgb(31 41 55 / var(--tw-bg-opacity, 1))}.bg-green-200{--tw-bg-opacity:1;background-color:rgb(187 247 208 / var(--tw-bg-opacity, 1))}.bg-green-300\/20{background-color:rgb(134 239 172 / 0.2)}.bg-green-400\/20{background-color:rgb(74 222 128 / 0.2)}.bg-green-600{--tw-bg-opacity:1;background-color:rgb(22 163 74 / var(--tw-bg-opacity, 1))}.bg-green-600\/20{background-color:rgb(22 163 74 / 0.2)}.bg-green-700{--tw-bg-opacity:1;background-color:rgb(21 128 61 / var(--tw-bg-opacity, 1))}.bg-green-700\/20{background-color:rgb(21 128 61 / 0.2)}.bg-green-700\/30{background-color:rgb(21 128 61 / 0.3)}.bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity, 1))}.bg-white\/10{background-color:rgb(255 255 255 / 0.1)}.bg-gradient-to-b{background-image:linear-gradient(to bottom, var(--tw-gradient-stops))}.from-gray-900{--tw-gradient-from:#111827 var(--tw-gradient-from-position);--tw-gradient-to:rgb(17 24 39 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.from-green-100{--tw-gradient-from:#dcfce7 var(--tw-gradient-from-position);--tw-gradient-to:rgb(220 252 231 / 0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.to-black{--tw-gradient-to:#000 var(--tw-gradient-to-position)}.to-white{--tw-gradient-to:#fff var(--tw-gradient-to-position)}.object-cover{object-fit:cover}.p-10{padding:2.5rem}.p-2{padding:0.5rem}.p-8{padding:2rem}.px-14{padding-left:3.5rem;padding-right:3.5rem}.px-2{padding-left:0.5rem;padding-right:0.5rem}.px-4{padding-left:1rem;padding-right:1rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.px-8{padding-left:2rem;padding-right:2rem}.py-16{padding-top:4rem;padding-bottom:4rem}.py-2{padding-top:0.5rem;padding-bottom:0.5rem}.py-3{padding-top:0.75rem;padding-bottom:0.75rem}.py-36{padding-top:9rem;padding-bottom:9rem}.py-4{padding-top:1rem;padding-bottom:1rem}.py-6{padding-top:1.5rem;padding-bottom:1.5rem}.pt-8{padding-top:2rem}.text-center{text-align:center}.font-body{font-family:Roboto, sans-serif}.font-heading{font-family:Poppins, sans-serif}.text-2xl{font-size:1.5rem}.text-3xl{font-size:1.875rem}.text-5xl{font-size:3rem}.text-base{font-size:1rem}.text-lg{font-size:1.125rem}.text-sm{font-size:.875rem}.text-xl{font-size:1.25rem}.font-bold{font-weight:700}.font-extrabold{font-weight:800}.font-medium{font-weight:500}.font-semibold{font-weight:600}.leading-relaxed{line-height:1.625}.leading-tight{line-height:1.1}.tracking-tight{letter-spacing:-0.025em}.text-gray-200{--tw-text-opacity:1;color:rgb(229 231 235 / var(--tw-text-opacity, 1))}.text-gray-600{--tw-text-opacity:1;color:rgb(75 85 99 / var(--tw-text-opacity, 1))}.text-gray-700{--tw-text-opacity:1;color:rgb(55 65 81 / var(--tw-text-opacity, 1))}.text-gray-800{--tw-text-opacity:1;color:rgb(31 41 55 / var(--tw-text-opacity, 1))}.text-gray-900{--tw-text-opacity:1;color:rgb(17 24 39 / var(--tw-text-opacity, 1))}.text-green-600{--tw-text-opacity:1;color:rgb(22 163 74 / var(--tw-text-opacity, 1))}.text-green-700{--tw-text-opacity:1;color:rgb(21 128 61 / var(--tw-text-opacity, 1))}.text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.opacity-0{opacity:0}.shadow-2xl{--tw-shadow:0 25px 50px -12px rgb(0 0 0 / 0.25);--tw-shadow-colored:0 25px 50px -12px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.shadow-lg{--tw-shadow:0 10px 15px rgba(0, 0, 0, 0.1), 0 4px 6px rgba(0, 0, 0, 0.1);--tw-shadow-colored:0 10px 15px var(--tw-shadow-color), 0 4px 6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.blur-3xl{--tw-blur:blur(64px);filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.filter{filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}.transition{transition-property:color, background-color, border-color, fill, stroke, opacity, box-shadow, transform, filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-text-decoration-color, -webkit-backdrop-filter;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.transition-all{transition-property:all;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.transition-colors{transition-property:color, background-color, border-color, fill, stroke, -webkit-text-decoration-color;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke;transition-property:color, background-color, border-color, text-decoration-color, fill, stroke, -webkit-text-decoration-color;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.transition-opacity{transition-property:opacity;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.transition-transform{transition-property:transform;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.duration-300{transition-duration:300ms}.duration-500{transition-duration:500ms}.duration-700{transition-duration:700ms}.hover\:-translate-y-2:hover{--tw-translate-y:-0.5rem;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.hover\:scale-105:hover{--tw-scale-x:1.05;--tw-scale-y:1.05;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.hover\:scale-110:hover{--tw-scale-x:1.1;--tw-scale-y:1.1;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.hover\:scale-125:hover{--tw-scale-x:1.25;--tw-scale-y:1.25;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.hover\:bg-gray-100:hover{--tw-bg-opacity:1;background-color:rgb(243 244 246 / var(--tw-bg-opacity, 1))}.hover\:bg-green-700:hover{--tw-bg-opacity:1;background-color:rgb(21 128 61 / var(--tw-bg-opacity, 1))}.hover\:bg-green-800:hover{--tw-bg-opacity:1;background-color:rgb(22 101 52 / var(--tw-bg-opacity, 1))}.hover\:text-gray-200:hover{--tw-text-opacity:1;color:rgb(229 231 235 / var(--tw-text-opacity, 1))}.hover\:text-green-600:hover{--tw-text-opacity:1;color:rgb(22 163 74 / var(--tw-text-opacity, 1))}.hover\:text-green-700:hover{--tw-text-opacity:1;color:rgb(21 128 61 / var(--tw-text-opacity, 1))}.hover\:text-white:hover{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity, 1))}.hover\:underline:hover{-webkit-text-decoration-line:underline;text-decoration-line:underline}.hover\:opacity-100:hover{opacity:1}.focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}.focus\:ring-2:focus{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.focus\:ring-4:focus{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(4px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.focus\:ring-green-300:focus{--tw-ring-opacity:1;--tw-ring-color:rgb(134 239 172 / var(--tw-ring-opacity, 1))}.focus\:ring-green-600:focus{--tw-ring-opacity:1;--tw-ring-color:rgb(22 163 74 / var(--tw-ring-opacity, 1))}.focus\:ring-offset-2:focus{--tw-ring-offset-width:2px}.focus\:ring-offset-gray-900:focus{--tw-ring-offset-color:#111827}.group:hover .group-hover\:rotate-12{--tw-rotate:12deg;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.group:hover .group-hover\:scale-110{--tw-scale-x:1.1;--tw-scale-y:1.1;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.group:hover .group-hover\:scale-x-100{--tw-scale-x:1;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}@media (min-width: 640px){.sm\:mx-2{margin-left:0.5rem;margin-right:0.5rem}.sm\:mb-0{margin-bottom:0px}.sm\:inline{display:inline}.sm\:h-14{height:3.5rem}.sm\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.sm\:flex-row{flex-direction:row}.sm\:space-x-4 > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(1rem * var(--tw-space-x-reverse));margin-left:calc(1rem * calc(1 - var(--tw-space-x-reverse)))}}@media (min-width: 768px){.md\:inline-flex{display:inline-flex}.md\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.md\:justify-start{justify-content:flex-start}.md\:text-left{text-align:left}.md\:text-7xl{font-size:4.5rem;line-height:1}}@media (min-width: 1024px){.lg\:static{position:static}.lg\:order-1{order:1}.lg\:order-2{order:2}.lg\:mt-0{margin-top:0px}.lg\:flex{display:flex}.lg\:hidden{display:none}.lg\:w-auto{width:auto}.lg\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}.lg\:grid-cols-3{grid-template-columns:repeat(3, minmax(0, 1fr))}.lg\:grid-cols-4{grid-template-columns:repeat(4, minmax(0, 1fr))}.lg\:flex-row{flex-direction:row}.lg\:space-x-6 > :not([hidden]) ~ :not([hidden]){--tw-space-x-reverse:0;margin-right:calc(1.5rem * var(--tw-space-x-reverse));margin-left:calc(1.5rem * calc(1 - var(--tw-space-x-reverse)))}.lg\:bg-transparent{background-color:transparent}.lg\:px-6{padding-left:1.5rem;padding-right:1.5rem}.lg\:hover\:bg-transparent:hover{background-color:transparent}.lg\:hover\:text-green-700:hover{--tw-text-opacity:1;color:rgb(21 128 61 / var(--tw-text-opacity, 1))}}</style></head>

<body>
        <?php include 'header.php'; ?>
    <!-- About Us Section -->
    <section class="py-36 bg-gradient-to-b from-green-100 to-white relative overflow-hidden">
        <!-- Wave Divider -->
        <div class="absolute top-0 left-0 w-full h-24 bg-green-200">
            <svg class="w-full h-full" viewBox="0 0 1440 100" preserveAspectRatio="none">
                <path fill="#ffffff" d="M0,0 C480,100 960,0 1440,100 V0 H0 Z"></path>
            </svg>
        </div>

        <!-- Background Decorations -->
        <div class="absolute inset-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute top-10 left-0 w-[600px] h-[600px] bg-green-300/20 rounded-full filter blur-3xl animate-float"></div>
            <div class="absolute bottom-0 right-0 w-[700px] h-[700px] bg-green-400/20 rounded-full filter blur-3xl animate-float animation-delay-4000"></div>
        </div>

        <div class="container mx-auto px-6 max-w-screen-xl relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-28 animate-fade-in">
                <span class="inline-block px-8 py-4 bg-green-700 text-white font-semibold rounded-xl text-lg mb-8 shadow-2xl">About Us</span>
                <h2 class="text-5xl md:text-7xl font-extrabold text-gray-900 font-heading mb-6 tracking-tight leading-tight">
                    FIASS
                </h2>
                <p class="text-xl text-gray-700 font-body max-w-4xl mx-auto leading-relaxed">
                    The Farmers Information and Advisory Support System (FIASS) was developed to address critical gaps in agricultural information access across Gomba District, Uganda. Despite the district's strong agricultural potential, farmers have historically lacked timely access to weather updates, market prices, pest alerts, and technical guidance from extension workers. FIASS bridges this gap through a centralized digital platform that connects farmers, extension officers, and district agricultural administrators.
                </p>
            </div>

            <!-- About Content -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 mb-36">
                <!-- Mission & Vision -->
                <div class="space-y-12">
                    <div class="bg-white rounded-3xl shadow-3d p-10 transform transition duration-500 hover:-translate-y-2 hover:shadow-3d-hover animate-slide-up">
                        <h3 class="text-3xl font-bold text-gray-900 font-heading mb-4">Our Mission</h3>
                        <p class="text-gray-600 font-body leading-relaxed text-lg">
                            To provide timely, accurate, and accessible agricultural information and advisory services to farmers in Gomba District — enhancing productivity, informed decision-making, and sustainable agricultural development.
                        </p>
                    </div>
                    <div class="bg-white rounded-3xl shadow-3d p-10 transform transition duration-500 hover:-translate-y-2 hover:shadow-3d-hover animate-slide-up animation-delay-200">
                        <h3 class="text-3xl font-bold text-gray-900 font-heading mb-4">Our Vision</h3>
                        <p class="text-gray-600 font-body leading-relaxed text-lg">
                            To be a leading regional provider of premium 
agricultural products, recognized for our commitment to sustainability, 
innovation, and fostering economic growth in farming communities.
                        </p>
                    </div>
                </div>

                <!-- Values -->
                <div class="bg-white rounded-3xl shadow-3d p-10 animate-slide-up animation-delay-400">
                    <h3 class="text-3xl font-bold text-gray-900 font-heading mb-8">Our Values</h3>
                    <ul class="space-y-6 text-gray-600 font-body text-lg">
                        <li class="flex items-start group">
                            <svg class="h-8 w-8 text-green-700 mr-4 mt-1 flex-shrink-0 transition-transform duration-300 group-hover:rotate-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span><strong>Quality:</strong> We adhere to rigorous standards to ensure our products meet international expectations.</span>
                        </li>
                        <li class="flex items-start group">
                            <svg class="h-8 w-8 text-green-700 mr-4 mt-1 flex-shrink-0 transition-transform duration-300 group-hover:rotate-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span><strong>Sustainability:</strong> We promote eco-friendly farming and fair-trade practices to protect our planet.</span>
                        </li>
                        <li class="flex items-start group">
                            <svg class="h-8 w-8 text-green-700 mr-4 mt-1 flex-shrink-0 transition-transform duration-300 group-hover:rotate-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span><strong>Community:</strong> We empower farmers through training, fair wages, and long-term partnerships.</span>
                        </li>
                        <li class="flex items-start group">
                            <svg class="h-8 w-8 text-green-700 mr-4 mt-1 flex-shrink-0 transition-transform duration-300 group-hover:rotate-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span><strong>Integrity:</strong> We operate with transparency and trust in all our dealings.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Our Team Section -->
            <div class="text-center mb-28 animate-fade-in">
                <h2 class="text-5xl md:text-7xl font-extrabold text-gray-900 font-heading mb-6 tracking-tight">Our Team</h2>
                <p class="text-xl text-gray-700 font-body max-w-4xl mx-auto leading-relaxed">
                    Meet the team driving FIASS’s mission to 
deliver world-class agricultural products with passion and expertise.
                </p>
            </div>

            <!-- Team Hierarchy -->
            <div class="relative mb-36">
                <!-- Board Level -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-20 animate-slide-up">
                    <!-- Ggayi Elijah -->
                    <div class="relative bg-white rounded-3xl shadow-3d p-8 transform transition duration-700 tilt-card hover:shadow-3d-hover">
                        <div class="relative w-64 h-64 mx-auto mb-8 overflow-hidden rounded-full border-4 border-green-700">
                            <img src="assets/elija.jpeg" alt="Ggayi Elijah" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                            <div class="absolute inset-0 bg-green-700/20 opacity-0 hover:opacity-100 transition-opacity duration-500"></div>
                        </div>
                        <h4 class="text-3xl font-bold text-gray-900 font-heading mb-2">Ggayi Elijah</h4>
                        <p class="text-green-700 font-body mb-4 text-lg font-semibold">Chairman, Board of Directors</p>
                        <p class="text-gray-600 font-body mb-6 text-base leading-relaxed">
                            Ggayi steers FIASS with over a decade
 of agribusiness expertise, driving strategic growth and global impact.
                        </p>
                        <div class="flex justify-center space-x-6">
                            <a href="mailto:info@fiass.ug" class="text-gray-800 hover:text-green-700 transition duration-300 transform hover:scale-125">
                                <span class="sr-only">Email</span>
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </a>
                            <a href="tel:+256776483063" class="text-gray-800 hover:text-green-700 transition duration-300 transform hover:scale-125">
                                <span class="sr-only">Phone</span>
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Dr. Richard Miiro -->
                    <div class="relative bg-white rounded-3xl shadow-3d p-8 transform transition duration-700 tilt-card hover:shadow-3d-hover">
                        <div class="relative w-64 h-64 mx-auto mb-8 overflow-hidden rounded-full border-4 border-green-700">
                            <img src="assets/2.jpeg" alt="Dr. Richard Miiro" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                            <div class="absolute inset-0 bg-green-700/20 opacity-0 hover:opacity-100 transition-opacity duration-500"></div>
                        </div>
                        <h4 class="text-3xl font-bold text-gray-900 font-heading mb-2">Dr. Richard Miiro</h4>
                        <p class="text-green-700 font-body mb-4 text-lg font-semibold">Vice Chairman, Board of Directors</p>
                        <p class="text-gray-600 font-body mb-6 text-base leading-relaxed">
                            Dr. Miiro provides strategic oversight, 
leveraging his expertise to advance FIASS’s mission.
                        </p>
                        <div class="flex justify-center space-x-6">
                            <a href="#" class="text-gray-800 hover:text-green-700 transition duration-300 transform hover:scale-125">
                                <span class="sr-only">LinkedIn</span>
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"></path>
                                    <circle cx="4" cy="4" r="2"></circle>
                                </svg>
                            </a>
                            <a href="#" class="text-gray-800 hover:text-green-700 transition duration-300 transform hover:scale-125">
                                <span class="sr-only">Twitter</span>
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Connector Line -->
                <div class="relative flex justify-center mb-12">
                    <div class="w-1 h-24 bg-green-700/30 rounded-full"></div>
                </div>

                <!-- Management Level -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 animate-slide-up animation-delay-400">
                    <!-- Miiro Daniel -->
                    <div class="relative bg-white rounded-3xl shadow-3d p-8 transform transition duration-700 tilt-card hover:shadow-3d-hover">
                        <div class="relative w-52 h-52 mx-auto mb-8 overflow-hidden rounded-full border-4 border-green-600">
                            <img src="assets/3.jpeg" alt="Miiro Daniel" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                            <div class="absolute inset-0 bg-green-600/20 opacity-0 hover:opacity-100 transition-opacity duration-500"></div>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-900 font-heading mb-2">Miiro Daniel</h4>
                        <p class="text-green-600 font-body mb-4 text-base font-semibold">Operations Manager</p>
                        <p class="text-gray-600 font-body mb-6 text-sm leading-relaxed">
                            Daniel ensures seamless operations, managing
 sourcing and logistics to deliver top-quality products globally.
                        </p>
                        <div class="flex justify-center space-x-6">
                            <a href="#" class="text-gray-800 hover:text-green-600 transition duration-300 transform hover:scale-125">
                                <span class="sr-only">LinkedIn</span>
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"></path>
                                    <circle cx="4" cy="4" r="2"></circle>
                                </svg>
                            </a>
                            <a href="#" class="text-gray-800 hover:text-green-600 transition duration-300 transform hover:scale-125">
                                <span class="sr-only">Twitter</span>
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Treasure Rebecca -->
                    <div class="relative bg-white rounded-3xl shadow-3d p-8 transform transition duration-700 tilt-card hover:shadow-3d-hover">
                        <div class="relative w-52 h-52 mx-auto mb-8 overflow-hidden rounded-full border-4 border-green-600">
                            <img src="assets/becky.jpeg" alt="Treasure Rebecca" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                            <div class="absolute inset-0 bg-green-600/20 opacity-0 hover:opacity-100 transition-opacity duration-500"></div>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-900 font-heading mb-2">Nakayiza Rebecca</h4>
                        <p class="text-green-600 font-body mb-4 text-base font-semibold">Public Relations Manager</p>
                        <p class="text-gray-600 font-body mb-6 text-sm leading-relaxed">
                            Rebecca drives public relations strategy, fostering robust partnerships for sustainable agricultural development.
                        </p>
                        <div class="flex justify-center space-x-6">
                            <a href="#" class="text-gray-800 hover:text-green-600 transition duration-300 transform hover:scale-125">
                                <span class="sr-only">LinkedIn</span>
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"></path>
                                    <circle cx="4" cy="4" r="2"></circle>
                                </svg>
                            </a>
                            <a href="#" class="text-gray-800 hover:text-green-600 transition duration-300 transform hover:scale-125">
                                <span class="sr-only">Twitter</span>
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Nakayiza Rebecca -->
                    <div class="relative bg-white rounded-3xl shadow-3d p-8 transform transition duration-700 tilt-card hover:shadow-3d-hover">
                        <div class="relative w-52 h-52 mx-auto mb-8 overflow-hidden rounded-full border-4 border-green-600">
                            <img src="assets/mosh.jpg" alt="Nakayiza Rebecca" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                            <div class="absolute inset-0 bg-green-600/20 opacity-0 hover:opacity-100 transition-opacity duration-500"></div>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-900 font-heading mb-2">Moshin Gyagenda</h4>
                        <p class="text-green-600 font-body mb-4 text-base font-semibold">Software Engineer</p>
                        <p class="text-gray-600 font-body mb-6 text-sm leading-relaxed">
                            Moshin drives FIASS’s digital 
innovation, developing robust software solutions to enhance operational 
efficiency and global reach.
                        </p>
                        <div class="flex justify-center space-x-6">
                            <a href="#" class="text-gray-800 hover:text-green-600 transition duration-300 transform hover:scale-125">
                                <span class="sr-only">LinkedIn</span>
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"></path>
                                    <circle cx="4" cy="4" r="2"></circle>
                                </svg>
                            </a>
                            <a href="#" class="text-gray-800 hover:text-green-600 transition duration-300 transform hover:scale-125">
                                <span class="sr-only">Twitter</span>
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="text-center mt-36 animate-fade-in">
                <p class="text-2xl text-gray-700 font-body mb-12 max-w-3xl mx-auto leading-relaxed font-medium">
                    Ready to partner with us or join our mission for global agricultural excellence?
                </p>
                <a href="contact.php" class="inline-block px-14 py-6 bg-green-700 text-white font-semibold text-xl rounded-xl hover:bg-green-800 focus:ring-4 focus:ring-green-300 transition duration-300 transform hover:-translate-y-2 shadow-3d">
                    Get in Touch
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'footer.php'; ?>    <!-- Preloader start -->

    <?php include 'whatsapp.php'; ?>

    <script src="assets/cdn.min.js" defer="defer"></script>
    <script src="assets/flowbite.min.js"></script>
    <script src="assets/jquery.min.js"></script>
    <!-- Add jQuery and Owl Carousel JS -->
    <script src="assets/jquery-3.6.0.min.js"></script>
    <script src="assets/owl.carousel.min.js"></script>
    <script src="assets/swiper-bundle.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#16a34a', // Updated to Tailwind green-600
                        secondary: '#0f172a', // Keep your secondary color
                        accent: '#ff6f61', // Keep your accent color
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'], // Inter for clean, modern sans-serif
                        heading: ['Poppins', 'sans-serif'], // Poppins for headings
                        body: ['Roboto', 'sans-serif'], // Roboto for body text
                    },
                    fontSize: {
                        'xs': '.75rem', // Extra small
                        'sm': '.875rem', // Small
                        'base': '1rem', // Base text size
                        'lg': '1.125rem', // Large text size
                        'xl': '1.25rem', // Extra large text size
                        '2xl': '1.5rem', // 2X Large text size
                        '3xl': '1.875rem', // 3X Large text size
                        '4xl': '2.25rem', // 4X Large text size
                        '5xl': '3rem', // 5X Large text size
                    },
                    spacing: {
                        '14': '3.5rem', // Custom spacing value
                        '15': '3.75rem', // Custom spacing value
                    },
                    lineHeight: {
                        'tight': '1.1', // Tight line height for modern look
                        'snug': '1.375', // Snug line height
                        'relaxed': '1.625', // Relaxed line height
                    },
                    boxShadow: {
                        'xl': '0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08)', // Soft shadow
                        'lg': '0 10px 15px rgba(0, 0, 0, 0.1), 0 4px 6px rgba(0, 0, 0, 0.1)', // Light shadow
                        'md': '0 4px 6px rgba(0, 0, 0, 0.1)', // Medium shadow
                    },
                    screens: {
                        'xs': '475px', // Added extra small screen size for mobile-first design
                        'sm': '640px', // Small devices
                        'md': '768px', // Medium devices
                        'lg': '1024px', // Large devices
                        'xl': '1280px', // Extra large devices
                        '2xl': '1536px', // 2x Extra large devices
                    },
                    borderRadius: {
                        'lg': '1rem', // Large border radius
                        'full': '9999px', // Full rounded borders for buttons and icons
                    },
                    typography: {
                        DEFAULT: {
                            css: {
                                color: '#333',
                                a: {
                                    color: '#1D4ED8', // Blue links for accessibility
                                    '&:hover': {
                                        color: '#1E40AF', // Darker blue on hover
                                    },
                                },
                                h1: {
                                    fontFamily: 'Poppins, sans-serif', // Stylish modern header font
                                    fontSize: '2.25rem',
                                    fontWeight: '800', // Bold weight for primary headers
                                    lineHeight: '1.2',
                                },
                                h2: {
                                    fontFamily: 'Poppins, sans-serif',
                                    fontSize: '1.875rem',
                                    fontWeight: '700', // Semi-bold weight for secondary headers
                                    lineHeight: '1.3',
                                },
                                h3: {
                                    fontFamily: 'Poppins, sans-serif',
                                    fontSize: '1.5rem',
                                    fontWeight: '600', // Medium weight for tertiary headers
                                    lineHeight: '1.4',
                                },
                                p: {
                                    fontFamily: 'Roboto, sans-serif', // Smooth and legible text for body
                                    fontSize: '1rem',
                                    fontWeight: '400', // Regular weight for body text
                                    lineHeight: '1.6',
                                },
                            },
                        },
                    },
                },
            },
        };
    </script>
    <script>
        $(document).ready(function() {
            $(".owl-carousel").owlCarousel({
                items: 3, // Number of items visible at once
                loop: true, // Infinite loop
                margin: 10, // Space between items
                autoplay: true, // Auto play the carousel
                autoplayTimeout: 3000, // Time between each slide (in ms)
                autoplayHoverPause: true, // Pause autoplay on hover
                responsive: {
                    0: {
                        items: 1, // 1 item visible on small screens
                    },
                    600: {
                        items: 2, // 2 items visible on medium screens
                    },
                    1000: {
                        items: 3, // 3 items visible on large screens
                    },
                },
            });
        });
    </script>

    <script>
        new Swiper('.swiper', {
            effect: 'fade',
            loop: true,
            autoplay: {
                delay: 5000,
            },
            fadeEffect: {
                crossFade: true,
            },
            navigation: {
                prevEl: '.swiper-prev-button',
                nextEl: '.swiper-next-button',
            },
        })
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const counters = document.querySelectorAll('.number-animation');
            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        const updateCount = () => {
                            const target = +counter.getAttribute('data-target');
                            const current = +counter.innerText;
                            const increment = target / 100;

                            if (current < target) {
                                counter.innerText = Math.ceil(current + increment);
                                setTimeout(updateCount, 20);
                            } else {
                                counter.innerText = target;
                            }
                        };
                        updateCount();
                        observer.unobserve(counter);
                    }
                });
            }, {
                threshold: 0.5
              </script>
</body></html>></html>
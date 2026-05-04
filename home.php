<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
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

        @keyframes blob {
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

        @keyframes spin-slow {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes reverse-spin {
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
    <style>
        *,
        ::before,
        ::after {
            --tw-border-spacing-x: 0;
            --tw-border-spacing-y: 0;
            --tw-translate-x: 0;
            --tw-translate-y: 0;
            --tw-rotate: 0;
            --tw-skew-x: 0;
            --tw-skew-y: 0;
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            --tw-pan-x: ;
            --tw-pan-y: ;
            --tw-pinch-zoom: ;
            --tw-scroll-snap-strictness: proximity;
            --tw-gradient-from-position: ;
            --tw-gradient-via-position: ;
            --tw-gradient-to-position: ;
            --tw-ordinal: ;
            --tw-slashed-zero: ;
            --tw-numeric-figure: ;
            --tw-numeric-spacing: ;
            --tw-numeric-fraction: ;
            --tw-ring-inset: ;
            --tw-ring-offset-width: 0px;
            --tw-ring-offset-color: #fff;
            --tw-ring-color: rgb(59 130 246 / 0.5);
            --tw-ring-offset-shadow: 0 0 #0000;
            --tw-ring-shadow: 0 0 #0000;
            --tw-shadow: 0 0 #0000;
            --tw-shadow-colored: 0 0 #0000;
            --tw-blur: ;
            --tw-brightness: ;
            --tw-contrast: ;
            --tw-grayscale: ;
            --tw-hue-rotate: ;
            --tw-invert: ;
            --tw-saturate: ;
            --tw-sepia: ;
            --tw-drop-shadow: ;
            --tw-backdrop-blur: ;
            --tw-backdrop-brightness: ;
            --tw-backdrop-contrast: ;
            --tw-backdrop-grayscale: ;
            --tw-backdrop-hue-rotate: ;
            --tw-backdrop-invert: ;
            --tw-backdrop-opacity: ;
            --tw-backdrop-saturate: ;
            --tw-backdrop-sepia: ;
            --tw-contain-size: ;
            --tw-contain-layout: ;
            --tw-contain-paint: ;
            --tw-contain-style:
        }

        ::backdrop {
            --tw-border-spacing-x: 0;
            --tw-border-spacing-y: 0;
            --tw-translate-x: 0;
            --tw-translate-y: 0;
            --tw-rotate: 0;
            --tw-skew-x: 0;
            --tw-skew-y: 0;
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            --tw-pan-x: ;
            --tw-pan-y: ;
            --tw-pinch-zoom: ;
            --tw-scroll-snap-strictness: proximity;
            --tw-gradient-from-position: ;
            --tw-gradient-via-position: ;
            --tw-gradient-to-position: ;
            --tw-ordinal: ;
            --tw-slashed-zero: ;
            --tw-numeric-figure: ;
            --tw-numeric-spacing: ;
            --tw-numeric-fraction: ;
            --tw-ring-inset: ;
            --tw-ring-offset-width: 0px;
            --tw-ring-offset-color: #fff;
            --tw-ring-color: rgb(59 130 246 / 0.5);
            --tw-ring-offset-shadow: 0 0 #0000;
            --tw-ring-shadow: 0 0 #0000;
            --tw-shadow: 0 0 #0000;
            --tw-shadow-colored: 0 0 #0000;
            --tw-blur: ;
            --tw-brightness: ;
            --tw-contrast: ;
            --tw-grayscale: ;
            --tw-hue-rotate: ;
            --tw-invert: ;
            --tw-saturate: ;
            --tw-sepia: ;
            --tw-drop-shadow: ;
            --tw-backdrop-blur: ;
            --tw-backdrop-brightness: ;
            --tw-backdrop-contrast: ;
            --tw-backdrop-grayscale: ;
            --tw-backdrop-hue-rotate: ;
            --tw-backdrop-invert: ;
            --tw-backdrop-opacity: ;
            --tw-backdrop-saturate: ;
            --tw-backdrop-sepia: ;
            --tw-contain-size: ;
            --tw-contain-layout: ;
            --tw-contain-paint: ;
            --tw-contain-style:
        }

        /* ! tailwindcss v3.4.17 | MIT License | https://tailwindcss.com */
        *,
        ::after,
        ::before {
            box-sizing: border-box;
            border-width: 0;
            border-style: solid;
            border-color: #e5e7eb
        }

        ::after,
        ::before {
            --tw-content: ''
        }

        :host,
        html {
            line-height: 1.5;
            -webkit-text-size-adjust: 100%;
            -moz-tab-size: 4;
            tab-size: 4;
            font-family: Inter, sans-serif;
            font-feature-settings: normal;
            font-variation-settings: normal;
            -webkit-tap-highlight-color: transparent
        }

        body {
            margin: 0;
            line-height: inherit
        }

        hr {
            height: 0;
            color: inherit;
            border-top-width: 1px
        }

        abbr:where([title]) {
            -webkit-text-decoration: underline dotted;
            text-decoration: underline dotted
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-size: inherit;
            font-weight: inherit
        }

        a {
            color: inherit;
            text-decoration: inherit
        }

        b,
        strong {
            font-weight: bolder
        }

        code,
        kbd,
        pre,
        samp {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-feature-settings: normal;
            font-variation-settings: normal;
            font-size: 1em
        }

        small {
            font-size: 80%
        }

        sub,
        sup {
            font-size: 75%;
            line-height: 0;
            position: relative;
            vertical-align: baseline
        }

        sub {
            bottom: -.25em
        }

        sup {
            top: -.5em
        }

        table {
            text-indent: 0;
            border-color: inherit;
            border-collapse: collapse
        }

        button,
        input,
        optgroup,
        select,
        textarea {
            font-family: inherit;
            font-feature-settings: inherit;
            font-variation-settings: inherit;
            font-size: 100%;
            font-weight: inherit;
            line-height: inherit;
            letter-spacing: inherit;
            color: inherit;
            margin: 0;
            padding: 0
        }

        button,
        select {
            text-transform: none
        }

        button,
        input:where([type=button]),
        input:where([type=reset]),
        input:where([type=submit]) {
            -webkit-appearance: button;
            background-color: transparent;
            background-image: none
        }

        :-moz-focusring {
            outline: auto
        }

        :-moz-ui-invalid {
            box-shadow: none
        }

        progress {
            vertical-align: baseline
        }

        ::-webkit-inner-spin-button,
        ::-webkit-outer-spin-button {
            height: auto
        }

        [type=search] {
            -webkit-appearance: textfield;
            outline-offset: -2px
        }

        ::-webkit-search-decoration {
            -webkit-appearance: none
        }

        ::-webkit-file-upload-button {
            -webkit-appearance: button;
            font: inherit
        }

        summary {
            display: list-item
        }

        blockquote,
        dd,
        dl,
        figure,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        hr,
        p,
        pre {
            margin: 0
        }

        fieldset {
            margin: 0;
            padding: 0
        }

        legend {
            padding: 0
        }

        menu,
        ol,
        ul {
            list-style: none;
            margin: 0;
            padding: 0
        }

        dialog {
            padding: 0
        }

        textarea {
            resize: vertical
        }

        input::placeholder,
        textarea::placeholder {
            opacity: 1;
            color: #9ca3af
        }

        [role=button],
        button {
            cursor: pointer
        }

        :disabled {
            cursor: default
        }

        audio,
        canvas,
        embed,
        iframe,
        img,
        object,
        svg,
        video {
            display: block;
            vertical-align: middle
        }

        img,
        video {
            max-width: 100%;
            height: auto
        }

        [hidden]:where(:not([hidden=until-found])) {
            display: none
        }

        .container {
            width: 100%
        }

        @media (min-width: 475px) {
            .container {
                max-width: 475px
            }
        }

        @media (min-width: 640px) {
            .container {
                max-width: 640px
            }
        }

        @media (min-width: 768px) {
            .container {
                max-width: 768px
            }
        }

        @media (min-width: 1024px) {
            .container {
                max-width: 1024px
            }
        }

        @media (min-width: 1280px) {
            .container {
                max-width: 1280px
            }
        }

        @media (min-width: 1536px) {
            .container {
                max-width: 1536px
            }
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0
        }

        .absolute {
            position: absolute
        }

        .relative {
            position: relative
        }

        .sticky {
            position: sticky
        }

        .inset-0 {
            inset: 0px
        }

        .-bottom-1 {
            bottom: -0.25rem
        }

        .-bottom-4 {
            bottom: -1rem
        }

        .-right-4 {
            right: -1rem
        }

        .bottom-0 {
            bottom: 0px
        }

        .bottom-10 {
            bottom: 2.5rem
        }

        .bottom-5 {
            bottom: 1.25rem
        }

        .left-0 {
            left: 0px
        }

        .left-1\/2 {
            left: 50%
        }

        .left-1\/3 {
            left: 33.333333%
        }

        .left-1\/4 {
            left: 25%
        }

        .left-10 {
            left: 2.5rem
        }

        .left-4 {
            left: 1rem
        }

        .right-0 {
            right: 0px
        }

        .right-1\/4 {
            right: 25%
        }

        .right-10 {
            right: 2.5rem
        }

        .right-4 {
            right: 1rem
        }

        .top-0 {
            top: 0px
        }

        .top-1\/2 {
            top: 50%
        }

        .top-1\/3 {
            top: 33.333333%
        }

        .top-10 {
            top: 2.5rem
        }

        .top-16 {
            top: 4rem
        }

        .top-full {
            top: 100%
        }

        .z-10 {
            z-index: 10
        }

        .z-30 {
            z-index: 30
        }

        .z-50 {
            z-index: 50
        }

        .z-20 {
            z-index: 20
        }

        .mx-auto {
            margin-left: auto;
            margin-right: auto
        }

        .mb-12 {
            margin-bottom: 3rem
        }

        .mb-16 {
            margin-bottom: 4rem
        }

        .mb-2 {
            margin-bottom: 0.5rem
        }

        .mb-3 {
            margin-bottom: 0.75rem
        }

        .mb-4 {
            margin-bottom: 1rem
        }

        .mb-6 {
            margin-bottom: 1.5rem
        }

        .ml-2 {
            margin-left: 0.5rem
        }

        .mr-1 {
            margin-right: 0.25rem
        }

        .mr-2 {
            margin-right: 0.5rem
        }

        .mr-3 {
            margin-right: 0.75rem
        }

        .mr-4 {
            margin-right: 1rem
        }

        .mt-1 {
            margin-top: 0.25rem
        }

        .mt-12 {
            margin-top: 3rem
        }

        .mt-16 {
            margin-top: 4rem
        }

        .mt-2 {
            margin-top: 0.5rem
        }

        .mt-4 {
            margin-top: 1rem
        }

        .mt-8 {
            margin-top: 2rem
        }

        .block {
            display: block
        }

        .inline-block {
            display: inline-block
        }

        .flex {
            display: flex
        }

        .inline-flex {
            display: inline-flex
        }

        .grid {
            display: grid
        }

        .hidden {
            display: none
        }

        .h-0\.5 {
            height: 0.125rem
        }

        .h-1 {
            height: 0.25rem
        }

        .h-10 {
            height: 2.5rem
        }

        .h-12 {
            height: 3rem
        }

        .h-16 {
            height: 4rem
        }

        .h-20 {
            height: 5rem
        }

        .h-3 {
            height: 0.75rem
        }

        .h-32 {
            height: 8rem
        }

        .h-4 {
            height: 1rem
        }

        .h-40 {
            height: 10rem
        }

        .h-48 {
            height: 12rem
        }

        .h-5 {
            height: 1.25rem
        }

        .h-56 {
            height: 14rem
        }

        .h-6 {
            height: 1.5rem
        }

        .h-64 {
            height: 16rem
        }

        .h-7 {
            height: 1.75rem
        }

        .h-72 {
            height: 18rem
        }

        .h-8 {
            height: 2rem
        }

        .h-80 {
            height: 20rem
        }

        .h-96 {
            height: 24rem
        }

        .h-\[400px\] {
            height: 400px
        }

        .h-full {
            height: 100%
        }

        .h-screen {
            height: 100vh
        }

        .w-10 {
            width: 2.5rem
        }

        .w-12 {
            width: 3rem
        }

        .w-16 {
            width: 4rem
        }

        .w-20 {
            width: 5rem
        }

        .w-3 {
            width: 0.75rem
        }

        .w-32 {
            width: 8rem
        }

        .w-4 {
            width: 1rem
        }

        .w-48 {
            width: 12rem
        }

        .w-5 {
            width: 1.25rem
        }

        .w-56 {
            width: 14rem
        }

        .w-6 {
            width: 1.5rem
        }

        .w-64 {
            width: 16rem
        }

        .w-7 {
            width: 1.75rem
        }

        .w-72 {
            width: 18rem
        }

        .w-8 {
            width: 2rem
        }

        .w-80 {
            width: 20rem
        }

        .w-96 {
            width: 24rem
        }

        .w-full {
            width: 100%
        }

        .max-w-2xl {
            max-width: 42rem
        }

        .max-w-3xl {
            max-width: 48rem
        }

        .max-w-5xl {
            max-width: 64rem
        }

        .max-w-6xl {
            max-width: 72rem
        }

        .max-w-screen-2xl {
            max-width: 1536px
        }

        .max-w-screen-xl {
            max-width: 1280px
        }

        .flex-shrink-0 {
            flex-shrink: 0
        }

        .shrink-0 {
            flex-shrink: 0
        }

        .flex-grow {
            flex-grow: 1
        }

        .origin-left {
            transform-origin: left
        }

        .-translate-x-1\/2 {
            --tw-translate-x: -50%;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .-translate-y-1\/2 {
            --tw-translate-y: -50%;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .-translate-x-full {
            --tw-translate-x: -100%;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .translate-x-0 {
            --tw-translate-x: 0px;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .translate-x-full {
            --tw-translate-x: 100%;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .scale-x-0 {
            --tw-scale-x: 0;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .transform {
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        @keyframes pulse {
            50% {
                opacity: .5
            }
        }

        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite
        }

        .cursor-pointer {
            cursor: pointer
        }

        .grid-cols-1 {
            grid-template-columns: repeat(1, minmax(0, 1fr))
        }

        .flex-col {
            flex-direction: column
        }

        .items-start {
            align-items: flex-start
        }

        .items-center {
            align-items: center
        }

        .justify-center {
            justify-content: center
        }

        .justify-between {
            justify-content: space-between
        }

        .gap-12 {
            gap: 3rem
        }

        .gap-4 {
            gap: 1rem
        }

        .gap-6 {
            gap: 1.5rem
        }

        .gap-8 {
            gap: 2rem
        }

        .space-x-2> :not([hidden])~ :not([hidden]) {
            --tw-space-x-reverse: 0;
            margin-right: calc(0.5rem * var(--tw-space-x-reverse));
            margin-left: calc(0.5rem * calc(1 - var(--tw-space-x-reverse)))
        }

        .space-x-3> :not([hidden])~ :not([hidden]) {
            --tw-space-x-reverse: 0;
            margin-right: calc(0.75rem * var(--tw-space-x-reverse));
            margin-left: calc(0.75rem * calc(1 - var(--tw-space-x-reverse)))
        }

        .space-x-4> :not([hidden])~ :not([hidden]) {
            --tw-space-x-reverse: 0;
            margin-right: calc(1rem * var(--tw-space-x-reverse));
            margin-left: calc(1rem * calc(1 - var(--tw-space-x-reverse)))
        }

        .space-y-3> :not([hidden])~ :not([hidden]) {
            --tw-space-y-reverse: 0;
            margin-top: calc(0.75rem * calc(1 - var(--tw-space-y-reverse)));
            margin-bottom: calc(0.75rem * var(--tw-space-y-reverse))
        }

        .space-y-6> :not([hidden])~ :not([hidden]) {
            --tw-space-y-reverse: 0;
            margin-top: calc(1.5rem * calc(1 - var(--tw-space-y-reverse)));
            margin-bottom: calc(1.5rem * var(--tw-space-y-reverse))
        }

        .overflow-hidden {
            overflow: hidden
        }

        .scroll-smooth {
            scroll-behavior: smooth
        }

        .whitespace-nowrap {
            white-space: nowrap
        }

        .rounded-2xl {
            border-radius: 1rem
        }

        .rounded-full {
            border-radius: 9999px
        }

        .rounded-lg {
            border-radius: 1rem
        }

        .rounded-xl {
            border-radius: 0.75rem
        }

        .border {
            border-width: 1px
        }

        .border-2 {
            border-width: 2px
        }

        .border-b {
            border-bottom-width: 1px
        }

        .border-t {
            border-top-width: 1px
        }

        .border-gray-200 {
            --tw-border-opacity: 1;
            border-color: rgb(229 231 235 / var(--tw-border-opacity, 1))
        }

        .border-gray-400 {
            --tw-border-opacity: 1;
            border-color: rgb(156 163 175 / var(--tw-border-opacity, 1))
        }

        .border-gray-600 {
            --tw-border-opacity: 1;
            border-color: rgb(75 85 99 / var(--tw-border-opacity, 1))
        }

        .border-green-300 {
            --tw-border-opacity: 1;
            border-color: rgb(134 239 172 / var(--tw-border-opacity, 1))
        }

        .border-green-600 {
            --tw-border-opacity: 1;
            border-color: rgb(22 163 74 / var(--tw-border-opacity, 1))
        }

        .border-white\/20 {
            border-color: rgb(255 255 255 / 0.2)
        }

        .bg-amber-600 {
            --tw-bg-opacity: 1;
            background-color: rgb(217 119 6 / var(--tw-bg-opacity, 1))
        }

        .bg-amber-800 {
            --tw-bg-opacity: 1;
            background-color: rgb(146 64 14 / var(--tw-bg-opacity, 1))
        }

        .bg-black {
            --tw-bg-opacity: 1;
            background-color: rgb(0 0 0 / var(--tw-bg-opacity, 1))
        }

        .bg-gray-300 {
            --tw-bg-opacity: 1;
            background-color: rgb(209 213 219 / var(--tw-bg-opacity, 1))
        }

        .bg-gray-50 {
            --tw-bg-opacity: 1;
            background-color: rgb(249 250 251 / var(--tw-bg-opacity, 1))
        }

        .bg-gray-600 {
            --tw-bg-opacity: 1;
            background-color: rgb(75 85 99 / var(--tw-bg-opacity, 1))
        }

        .bg-gray-800 {
            --tw-bg-opacity: 1;
            background-color: rgb(31 41 55 / var(--tw-bg-opacity, 1))
        }

        .bg-green-100 {
            --tw-bg-opacity: 1;
            background-color: rgb(220 252 231 / var(--tw-bg-opacity, 1))
        }

        .bg-green-200 {
            --tw-bg-opacity: 1;
            background-color: rgb(187 247 208 / var(--tw-bg-opacity, 1))
        }

        .bg-green-300 {
            --tw-bg-opacity: 1;
            background-color: rgb(134 239 172 / var(--tw-bg-opacity, 1))
        }

        .bg-green-400 {
            --tw-bg-opacity: 1;
            background-color: rgb(74 222 128 / var(--tw-bg-opacity, 1))
        }

        .bg-green-500 {
            --tw-bg-opacity: 1;
            background-color: rgb(34 197 94 / var(--tw-bg-opacity, 1))
        }

        .bg-green-600 {
            --tw-bg-opacity: 1;
            background-color: rgb(22 163 74 / var(--tw-bg-opacity, 1))
        }

        .bg-green-700 {
            --tw-bg-opacity: 1;
            background-color: rgb(21 128 61 / var(--tw-bg-opacity, 1))
        }

        .bg-white {
            --tw-bg-opacity: 1;
            background-color: rgb(255 255 255 / var(--tw-bg-opacity, 1))
        }

        .bg-white\/10 {
            background-color: rgb(255 255 255 / 0.1)
        }

        .bg-white\/30 {
            background-color: rgb(255 255 255 / 0.3)
        }

        .bg-white\/50 {
            background-color: rgb(255 255 255 / 0.5)
        }

        .bg-white\/80 {
            background-color: rgb(255 255 255 / 0.8)
        }

        .bg-yellow-500 {
            --tw-bg-opacity: 1;
            background-color: rgb(234 179 8 / var(--tw-bg-opacity, 1))
        }

        .bg-gradient-to-b {
            background-image: linear-gradient(to bottom, var(--tw-gradient-stops))
        }

        .bg-gradient-to-br {
            background-image: linear-gradient(to bottom right, var(--tw-gradient-stops))
        }

        .bg-gradient-to-r {
            background-image: linear-gradient(to right, var(--tw-gradient-stops))
        }

        .bg-gradient-to-t {
            background-image: linear-gradient(to top, var(--tw-gradient-stops))
        }

        .from-black\/50 {
            --tw-gradient-from: rgb(0 0 0 / 0.5) var(--tw-gradient-from-position);
            --tw-gradient-to: rgb(0 0 0 / 0) var(--tw-gradient-to-position);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to)
        }

        .from-gray-50 {
            --tw-gradient-from: #f9fafb var(--tw-gradient-from-position);
            --tw-gradient-to: rgb(249 250 251 / 0) var(--tw-gradient-to-position);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to)
        }

        .from-gray-900 {
            --tw-gradient-from: #111827 var(--tw-gradient-from-position);
            --tw-gradient-to: rgb(17 24 39 / 0) var(--tw-gradient-to-position);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to)
        }

        .from-green-600\/10 {
            --tw-gradient-from: rgb(22 163 74 / 0.1) var(--tw-gradient-from-position);
            --tw-gradient-to: rgb(22 163 74 / 0) var(--tw-gradient-to-position);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to)
        }

        .from-green-900 {
            --tw-gradient-from: #14532d var(--tw-gradient-from-position);
            --tw-gradient-to: rgb(20 83 45 / 0) var(--tw-gradient-to-position);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to)
        }

        .from-white {
            --tw-gradient-from: #fff var(--tw-gradient-from-position);
            --tw-gradient-to: rgb(255 255 255 / 0) var(--tw-gradient-to-position);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to)
        }

        .to-black {
            --tw-gradient-to: #000 var(--tw-gradient-to-position)
        }

        .to-green-100 {
            --tw-gradient-to: #dcfce7 var(--tw-gradient-to-position)
        }

        .to-green-50 {
            --tw-gradient-to: #f0fdf4 var(--tw-gradient-to-position)
        }

        .to-green-600\/30 {
            --tw-gradient-to: rgb(22 163 74 / 0.3) var(--tw-gradient-to-position)
        }

        .to-green-700 {
            --tw-gradient-to: #15803d var(--tw-gradient-to-position)
        }

        .to-transparent {
            --tw-gradient-to: transparent var(--tw-gradient-to-position)
        }

        .object-cover {
            object-fit: cover
        }

        .object-center {
            object-position: center
        }

        .p-2 {
            padding: 0.5rem
        }

        .p-3 {
            padding: 0.75rem
        }

        .p-6 {
            padding: 1.5rem
        }

        .p-8 {
            padding: 2rem
        }

        .px-2 {
            padding-left: 0.5rem;
            padding-right: 0.5rem
        }

        .px-3 {
            padding-left: 0.75rem;
            padding-right: 0.75rem
        }

        .px-4 {
            padding-left: 1rem;
            padding-right: 1rem
        }

        .px-6 {
            padding-left: 1.5rem;
            padding-right: 1.5rem
        }

        .px-8 {
            padding-left: 2rem;
            padding-right: 2rem
        }

        .py-1 {
            padding-top: 0.25rem;
            padding-bottom: 0.25rem
        }

        .py-16 {
            padding-top: 4rem;
            padding-bottom: 4rem
        }

        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem
        }

        .py-20 {
            padding-top: 5rem;
            padding-bottom: 5rem
        }

        .py-3 {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem
        }

        .py-4 {
            padding-top: 1rem;
            padding-bottom: 1rem
        }

        .pt-8 {
            padding-top: 2rem
        }

        .text-center {
            text-align: center
        }

        .font-body {
            font-family: Roboto, sans-serif
        }

        .font-heading {
            font-family: Poppins, sans-serif
        }

        .text-3xl {
            font-size: 1.875rem
        }

        .text-4xl {
            font-size: 2.25rem
        }

        .text-base {
            font-size: 1rem
        }

        .text-lg {
            font-size: 1.125rem
        }

        .text-sm {
            font-size: .875rem
        }

        .text-xl {
            font-size: 1.25rem
        }

        .font-bold {
            font-weight: 700
        }

        .font-medium {
            font-weight: 500
        }

        .font-semibold {
            font-weight: 600
        }

        .italic {
            font-style: italic
        }

        .leading-relaxed {
            line-height: 1.625
        }

        .text-gray-200 {
            --tw-text-opacity: 1;
            color: rgb(229 231 235 / var(--tw-text-opacity, 1))
        }

        .text-gray-600 {
            --tw-text-opacity: 1;
            color: rgb(75 85 99 / var(--tw-text-opacity, 1))
        }

        .text-gray-700 {
            --tw-text-opacity: 1;
            color: rgb(55 65 81 / var(--tw-text-opacity, 1))
        }

        .text-gray-800 {
            --tw-text-opacity: 1;
            color: rgb(31 41 55 / var(--tw-text-opacity, 1))
        }

        .text-green-200 {
            --tw-text-opacity: 1;
            color: rgb(187 247 208 / var(--tw-text-opacity, 1))
        }

        .text-green-300 {
            --tw-text-opacity: 1;
            color: rgb(134 239 172 / var(--tw-text-opacity, 1))
        }

        .text-green-600 {
            --tw-text-opacity: 1;
            color: rgb(22 163 74 / var(--tw-text-opacity, 1))
        }

        .text-white {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity, 1))
        }

        .text-yellow-400 {
            --tw-text-opacity: 1;
            color: rgb(250 204 21 / var(--tw-text-opacity, 1))
        }

        .opacity-0 {
            opacity: 0
        }

        .opacity-10 {
            opacity: 0.1
        }

        .opacity-20 {
            opacity: 0.2
        }

        .opacity-30 {
            opacity: 0.3
        }

        .opacity-40 {
            opacity: 0.4
        }

        .mix-blend-multiply {
            mix-blend-mode: multiply
        }

        .shadow-2xl {
            --tw-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);
            --tw-shadow-colored: 0 25px 50px -12px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
        }

        .shadow-lg {
            --tw-shadow: 0 10px 15px rgba(0, 0, 0, 0.1), 0 4px 6px rgba(0, 0, 0, 0.1);
            --tw-shadow-colored: 0 10px 15px var(--tw-shadow-color), 0 4px 6px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
        }

        .shadow-md {
            --tw-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --tw-shadow-colored: 0 4px 6px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
        }

        .shadow-xl {
            --tw-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
            --tw-shadow-colored: 0 4px 6px var(--tw-shadow-color), 0 1px 3px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
        }

        .blur-3xl {
            --tw-blur: blur(64px);
            filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)
        }

        .brightness-105 {
            --tw-brightness: brightness(1.05);
            filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)
        }

        .brightness-110 {
            --tw-brightness: brightness(1.1);
            filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)
        }

        .contrast-125 {
            --tw-contrast: contrast(1.25);
            filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)
        }

        .saturate-150 {
            --tw-saturate: saturate(1.5);
            filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)
        }

        .filter {
            filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)
        }

        .backdrop-blur-sm {
            --tw-backdrop-blur: blur(4px);
            -webkit-backdrop-filter: var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);
            backdrop-filter: var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)
        }

        .transition {
            transition-property: color, background-color, border-color, fill, stroke, opacity, box-shadow, transform, filter, -webkit-text-decoration-color, -webkit-backdrop-filter;
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-text-decoration-color, -webkit-backdrop-filter;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms
        }

        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms
        }

        .transition-colors {
            transition-property: color, background-color, border-color, fill, stroke, -webkit-text-decoration-color;
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke;
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, -webkit-text-decoration-color;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms
        }

        .transition-opacity {
            transition-property: opacity;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms
        }

        .transition-transform {
            transition-property: transform;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms
        }

        .duration-300 {
            transition-duration: 300ms
        }

        .duration-500 {
            transition-duration: 500ms
        }

        .duration-700 {
            transition-duration: 700ms
        }

        .ease-in-out {
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1)
        }

        .hover\:-translate-y-2:hover {
            --tw-translate-y: -0.5rem;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .hover\:scale-105:hover {
            --tw-scale-x: 1.05;
            --tw-scale-y: 1.05;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .hover\:scale-110:hover {
            --tw-scale-x: 1.1;
            --tw-scale-y: 1.1;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .hover\:bg-gray-100:hover {
            --tw-bg-opacity: 1;
            background-color: rgb(243 244 246 / var(--tw-bg-opacity, 1))
        }

        .hover\:bg-green-600:hover {
            --tw-bg-opacity: 1;
            background-color: rgb(22 163 74 / var(--tw-bg-opacity, 1))
        }

        .hover\:bg-green-700:hover {
            --tw-bg-opacity: 1;
            background-color: rgb(21 128 61 / var(--tw-bg-opacity, 1))
        }

        .hover\:bg-white:hover {
            --tw-bg-opacity: 1;
            background-color: rgb(255 255 255 / var(--tw-bg-opacity, 1))
        }

        .hover\:bg-white\/20:hover {
            background-color: rgb(255 255 255 / 0.2)
        }

        .hover\:text-gray-200:hover {
            --tw-text-opacity: 1;
            color: rgb(229 231 235 / var(--tw-text-opacity, 1))
        }

        .hover\:text-white:hover {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity, 1))
        }

        .hover\:underline:hover {
            -webkit-text-decoration-line: underline;
            text-decoration-line: underline
        }

        .hover\:shadow-2xl:hover {
            --tw-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);
            --tw-shadow-colored: 0 25px 50px -12px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
        }

        .hover\:shadow-xl:hover {
            --tw-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
            --tw-shadow-colored: 0 4px 6px var(--tw-shadow-color), 0 1px 3px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
        }

        .focus\:outline-none:focus {
            outline: 2px solid transparent;
            outline-offset: 2px
        }

        .focus\:ring-2:focus {
            --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
            --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);
            box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)
        }

        .focus\:ring-4:focus {
            --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
            --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(4px + var(--tw-ring-offset-width)) var(--tw-ring-color);
            box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)
        }

        .focus\:ring-green-300:focus {
            --tw-ring-opacity: 1;
            --tw-ring-color: rgb(134 239 172 / var(--tw-ring-opacity, 1))
        }

        .focus\:ring-green-500:focus {
            --tw-ring-opacity: 1;
            --tw-ring-color: rgb(34 197 94 / var(--tw-ring-opacity, 1))
        }

        .focus\:ring-green-600:focus {
            --tw-ring-opacity: 1;
            --tw-ring-color: rgb(22 163 74 / var(--tw-ring-opacity, 1))
        }

        .focus\:ring-offset-2:focus {
            --tw-ring-offset-width: 2px
        }

        .focus\:ring-offset-gray-900:focus {
            --tw-ring-offset-color: #111827
        }

        .focus\:ring-offset-green-900:focus {
            --tw-ring-offset-color: #14532d
        }

        .group:hover .group-hover\:-translate-y-2 {
            --tw-translate-y: -0.5rem;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .group:hover .group-hover\:scale-105 {
            --tw-scale-x: 1.05;
            --tw-scale-y: 1.05;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .group:hover .group-hover\:scale-110 {
            --tw-scale-x: 1.1;
            --tw-scale-y: 1.1;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .group:hover .group-hover\:scale-x-100 {
            --tw-scale-x: 1;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .group:hover .group-hover\:bg-green-600 {
            --tw-bg-opacity: 1;
            background-color: rgb(22 163 74 / var(--tw-bg-opacity, 1))
        }

        .group:hover .group-hover\:bg-white\/50 {
            background-color: rgb(255 255 255 / 0.5)
        }

        .group:hover .group-hover\:text-green-700 {
            --tw-text-opacity: 1;
            color: rgb(21 128 61 / var(--tw-text-opacity, 1))
        }

        .group:hover .group-hover\:text-white {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity, 1))
        }

        .group:hover .group-hover\:opacity-100 {
            opacity: 1
        }

        .group:hover .group-hover\:opacity-20 {
            opacity: 0.2
        }

        .group:hover .group-hover\:shadow-xl {
            --tw-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
            --tw-shadow-colored: 0 4px 6px var(--tw-shadow-color), 0 1px 3px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
        }

        .group:focus .group-focus\:outline-none {
            outline: 2px solid transparent;
            outline-offset: 2px
        }

        .group:focus .group-focus\:ring-4 {
            --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
            --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(4px + var(--tw-ring-offset-width)) var(--tw-ring-color);
            box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)
        }

        .group:focus .group-focus\:ring-white {
            --tw-ring-opacity: 1;
            --tw-ring-color: rgb(255 255 255 / var(--tw-ring-opacity, 1))
        }

        @media (min-width: 640px) {
            .sm\:mx-2 {
                margin-left: 0.5rem;
                margin-right: 0.5rem
            }

            .sm\:mb-0 {
                margin-bottom: 0px
            }

            .sm\:inline {
                display: inline
            }

            .sm\:h-14 {
                height: 3.5rem
            }

            .sm\:grid-cols-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }

            .sm\:flex-row {
                flex-direction: row
            }

            .sm\:space-x-4> :not([hidden])~ :not([hidden]) {
                --tw-space-x-reverse: 0;
                margin-right: calc(1rem * var(--tw-space-x-reverse));
                margin-left: calc(1rem * calc(1 - var(--tw-space-x-reverse)))
            }
        }

        @media (min-width: 768px) {
            .md\:inline-flex {
                display: inline-flex
            }

            .md\:grid-cols-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }

            .md\:justify-start {
                justify-content: flex-start
            }

            .md\:text-left {
                text-align: left
            }

            .md\:text-4xl {
                font-size: 2.25rem
            }

            .md\:text-5xl {
                font-size: 3rem
            }
        }

        @media (min-width: 1024px) {
            .lg\:static {
                position: static
            }

            .lg\:order-1 {
                order: 1
            }

            .lg\:order-2 {
                order: 2
            }

            .lg\:mt-0 {
                margin-top: 0px
            }

            .lg\:block {
                display: block
            }

            .lg\:flex {
                display: flex
            }

            .lg\:grid {
                display: grid
            }

            .lg\:hidden {
                display: none
            }

            .lg\:w-auto {
                width: auto
            }

            .lg\:grid-cols-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }

            .lg\:grid-cols-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr))
            }

            .lg\:grid-cols-4 {
                grid-template-columns: repeat(4, minmax(0, 1fr))
            }

            .lg\:grid-cols-5 {
                grid-template-columns: repeat(5, minmax(0, 1fr))
            }

            .lg\:flex-row {
                flex-direction: row
            }

            .lg\:gap-4 {
                gap: 1rem
            }

            .lg\:gap-8 {
                gap: 2rem
            }

            .lg\:space-x-6> :not([hidden])~ :not([hidden]) {
                --tw-space-x-reverse: 0;
                margin-right: calc(1.5rem * var(--tw-space-x-reverse));
                margin-left: calc(1.5rem * calc(1 - var(--tw-space-x-reverse)))
            }

            .lg\:bg-transparent {
                background-color: transparent
            }

            .lg\:px-6 {
                padding-left: 1.5rem;
                padding-right: 1.5rem
            }

            .lg\:hover\:bg-transparent:hover {
                background-color: transparent
            }

            .lg\:hover\:text-green-700:hover {
                --tw-text-opacity: 1;
                color: rgb(21 128 61 / var(--tw-text-opacity, 1))
            }
        }

        @media (prefers-color-scheme: dark) {
            .dark\:bg-gray-800 {
                --tw-bg-opacity: 1;
                background-color: rgb(31 41 55 / var(--tw-bg-opacity, 1))
            }

            .dark\:bg-gray-800\/50 {
                background-color: rgb(31 41 55 / 0.5)
            }

            .dark\:hover\:bg-gray-800:hover {
                --tw-bg-opacity: 1;
                background-color: rgb(31 41 55 / var(--tw-bg-opacity, 1))
            }
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>
    <!-- Hero Section -->
    <div id="default-carousel" class="relative w-full h-screen" data-carousel="slide">
        <!-- Carousel wrapper -->
        <div class="relative h-full overflow-hidden rounded-lg">
            <!-- Item 1 -->
            <div class="block duration-700 ease-in-out absolute inset-0 transition-transform transform z-30 -translate-x-full z-10 hidden"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/11.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 1">
            </div>

            <!-- Item 2 -->
            <div class="duration-700 ease-in-out absolute inset-0 transition-transform transform z-30 -translate-x-full z-10 hidden"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/4.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 2">
            </div>

            <!-- Item 3 -->
            <div class="duration-700 ease-in-out absolute inset-0 transition-transform transform z-30 -translate-x-full z-10 hidden"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/5_002.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 3">
            </div>

            <!-- Item 4 -->
            <div class="duration-700 ease-in-out absolute inset-0 transition-transform transform z-30 -translate-x-full z-10 hidden"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/8.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 4">
            </div>

            <!-- Item 5 -->
            <div class="duration-700 ease-in-out absolute inset-0 transition-transform transform z-30 -translate-x-full z-10 hidden"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/5_002.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 5">
            </div>

            <!-- Item 6 -->
            <div class="duration-700 ease-in-out absolute inset-0 transition-transform transform z-30 -translate-x-full z-10 hidden"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/4_002.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 6">
            </div>

            <!-- Item 7 -->
            <div class="duration-700 ease-in-out absolute inset-0 transition-transform transform z-30 -translate-x-full z-10 hidden"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/5.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 7">
            </div>

            <!-- Item 8 -->
            <div class="duration-700 ease-in-out absolute inset-0 transition-transform transform z-30 -translate-x-full z-10"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/6_002.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 8">
            </div>

            <!-- Item 9 -->
            <div class="duration-700 ease-in-out absolute inset-0 transition-transform transform z-20 translate-x-0 z-30"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/7.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 9">
            </div>

            <!-- Item 10 -->
            <div class="duration-700 ease-in-out absolute inset-0 transition-transform transform translate-x-full z-20"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/10.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 10">
            </div>

            <!-- Item 11 -->
            <div class="hidden duration-700 ease-in-out absolute inset-0 transition-transform transform"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/9.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 11">
            </div>

            <!-- Item 12 -->
            <div class="hidden duration-700 ease-in-out absolute inset-0 transition-transform transform"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/6.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 12">
            </div>

            <!-- Item 13 -->
            <div class="duration-700 ease-in-out absolute inset-0 transition-transform transform -translate-x-full z-10 hidden"
                data-carousel-item="">
                <div class="absolute inset-0 bg-black opacity-40 z-10"></div>
                <img src="assets/5_002.jpeg"
                    class="block w-full h-full object-cover object-center brightness-110 contrast-125 saturate-150 transition-transform duration-700 ease-in-out hover:scale-105"
                    alt="Image 13">
            </div>
        </div>

        <!-- Slider indicators -->
        <div class="absolute z-30 flex space-x-3 -translate-x-1/2 bottom-5 left-1/2">
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 dark:bg-gray-800/50 hover:bg-white dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 1" data-carousel-slide-to="0"></button>
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 dark:bg-gray-800/50 hover:bg-white dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 dark:bg-gray-800/50 hover:bg-white dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 dark:bg-gray-800/50 hover:bg-white dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 4" data-carousel-slide-to="3"></button>
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 dark:bg-gray-800/50 hover:bg-white dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 5" data-carousel-slide-to="4"></button>
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 dark:bg-gray-800/50 hover:bg-white dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 6" data-carousel-slide-to="5"></button>
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 dark:bg-gray-800/50 hover:bg-white dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 7" data-carousel-slide-to="6"></button>
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 dark:bg-gray-800/50 hover:bg-white dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 8" data-carousel-slide-to="7"></button>
            <button type="button" class="w-3 h-3 rounded-full bg-white dark:bg-gray-800" aria-current="true"
                aria-label="Slide 9" data-carousel-slide-to="8"></button>
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 hover:bg-white dark:bg-gray-800/50 dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 10" data-carousel-slide-to="9"></button>
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 hover:bg-white dark:bg-gray-800/50 dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 11" data-carousel-slide-to="10"></button>
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 hover:bg-white dark:bg-gray-800/50 dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 12" data-carousel-slide-to="11"></button>
            <button type="button"
                class="w-3 h-3 rounded-full bg-white/50 hover:bg-white dark:bg-gray-800/50 dark:hover:bg-gray-800"
                aria-current="false" aria-label="Slide 13" data-carousel-slide-to="12"></button>
        </div>

        <!-- Slider controls -->
        <button type="button"
            class="absolute top-0 left-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
            data-carousel-prev="">
            <span
                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-white group-focus:outline-none">
                <svg class="w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 1 1 5l4 4"></path>
                </svg>
                <span class="sr-only">Previous</span>
            </span>
        </button>
        <button type="button"
            class="absolute top-0 right-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
            data-carousel-next="">
            <span
                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-white group-focus:outline-none">
                <svg class="w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 9 4-4-4-4"></path>
                </svg>
                <span class="sr-only">Next</span>
            </span>
        </button>
    </div>
    <section class="bg-gray-50 py-16 relative overflow-hidden">
        <!-- Background Blob Animations -->
        <div class="absolute top-0 left-0 w-64 h-64 bg-green-200 rounded-full opacity-20 animate-blob"></div>
        <div
            class="absolute bottom-0 right-0 w-80 h-80 bg-green-300 rounded-full opacity-20 animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute top-1/2 right-1/4 w-48 h-48 bg-green-400 rounded-full opacity-20 animate-blob animation-delay-4000">
        </div>

        <div class="container mx-auto px-4 max-w-screen-xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Text Content -->
                <div class="space-y-6">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 font-heading">
                        Your Trusted Agricultural Information & Advisory Platform for Gomba District
                    </h2>
                    <p class="text-lg text-gray-600 font-body leading-relaxed">
                        FIASS is a centralized web-based platform built for farmers in Gomba District. We deliver timely weather updates, market prices, pest alerts, and technical guidance — empowering every farmer to make informed decisions and improve productivity.
                    </p>
                    <p class="text-lg text-gray-600 font-body leading-relaxed">
                        Connecting farmers, extension workers, and district agricultural officers with real-time information, advisory content, and peer knowledge sharing.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                            Get Started
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <a href="#"
                            class="inline-flex items-center px-6 py-3 border border-green-600 text-green-600 font-medium rounded-lg hover:bg-green-600 hover:text-white transition-all duration-300">
                            Contact Us
                        </a>
                    </div>
                </div>
                <!-- Image with Animation -->
                <div class="relative">
                    <img src="assets/11.jpeg"
                        class="w-full h-[400px] object-cover rounded-xl shadow-lg brightness-105 contrast-110 saturate-125 animate-spin-slow"
                        alt="Farmers Information & Advisory Support System">
                    <div
                        class="absolute -bottom-4 -right-4 w-32 h-32 bg-green-600 rounded-full opacity-30 animate-reverse-spin">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gradient-to-br from-gray-50 to-green-100 relative overflow-hidden">
        <!-- Background Decorations -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden">
            <div
                class="absolute top-10 left-10 w-80 h-80 bg-green-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
            </div>
            <div
                class="absolute bottom-10 right-10 w-80 h-80 bg-green-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
            </div>
            <div
                class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-green-200 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-pulse">
            </div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <span
                    class="inline-block px-4 py-2 bg-green-600 text-white font-medium rounded-full text-sm mb-4 shadow-lg">SERVICES</span>
                <h2 class="text-3xl md:text-5xl font-heading font-bold text-gray-800 mb-4">Our Key Features
                </h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">Discover our comprehensive advisory features designed to empower farmers in Gomba District.</p>
            </div>

            <!-- Product Showcase -->
            <div class="max-w-6xl mx-auto relative">
                <!-- Product Carousel -->
                <div class="carousel overflow-hidden relative">
                    <div class="carousel-inner flex transition-transform duration-500 ease-in-out"
                        style="transform: translateX(-400%);">
                        <div
                            class="carousel-item flex-shrink-0 w-full grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                            <!-- Product Image -->
                            <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                                <img src="assets/4.jpeg" alt="Weather Alerts"
                                    class="w-full h-[400px] object-cover transform transition-transform duration-500 hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                            </div>

                            <!-- Product Info -->
                            <div class="space-y-6">
                                <h3 class="text-3xl font-heading font-bold text-gray-800">Weather Alerts</h3>
                                <p class="text-gray-600 leading-relaxed">Real-time weather forecasts and climate advisories to help farmers plan their activities.</p>
                            </div>
                        </div>
                        <div
                            class="carousel-item flex-shrink-0 w-full grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                            <!-- Product Image -->
                            <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                                <img src="assets/11.jpeg" alt="Market Prices"
                                    class="w-full h-[400px] object-cover transform transition-transform duration-500 hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                            </div>

                            <!-- Product Info -->
                            <div class="space-y-6">
                                <h3 class="text-3xl font-heading font-bold text-gray-800">Market Prices</h3>
                                <p class="text-gray-600 leading-relaxed">Up-to-date commodity prices to help farmers sell produce at the right time and right price.</p>
                            </div>
                        </div>
                        <div
                            class="carousel-item flex-shrink-0 w-full grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                            <!-- Product Image -->
                            <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                                <img src="assets/1.jpeg" alt="Pest Advisories"
                                    class="w-full h-[400px] object-cover transform transition-transform duration-500 hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                            </div>

                            <!-- Product Info -->
                            <div class="space-y-6">
                                <h3 class="text-3xl font-heading font-bold text-gray-800">Pest & Disease Advisories</h3>
                                <p class="text-gray-600 leading-relaxed">Timely alerts on pest outbreaks and disease control strategies from extension officers.</p>
                            </div>
                        </div>
                        <div
                            class="carousel-item flex-shrink-0 w-full grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                            <!-- Product Image -->
                            <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                                <img src="assets/coco-1.jpg" alt="Best Practices"
                                    class="w-full h-[400px] object-cover transform transition-transform duration-500 hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                            </div>

                            <!-- Product Info -->
                            <div class="space-y-6">
                                <h3 class="text-3xl font-heading font-bold text-gray-800">Farming Best Practices</h3>
                                <p class="text-gray-600 leading-relaxed">Expert-curated and peer-shared guidance on improved farming techniques for Gomba District.</p>
                            </div>
                        </div>
                        <div
                            class="carousel-item flex-shrink-0 w-full grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                            <!-- Product Image -->
                            <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                                <img src="assets/12.jpg" alt="Community Support"
                                    class="w-full h-[400px] object-cover transform transition-transform duration-500 hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                            </div>

                            <!-- Product Info -->
                            <div class="space-y-6">
                                <h3 class="text-3xl font-heading font-bold text-gray-800">Community Forums</h3>
                                <p class="text-gray-600 leading-relaxed">Connect with fellow farmers and extension workers to share experiences and solutions.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Controls -->
                    <button
                        class="prev-btn absolute top-1/2 left-4 transform -translate-y-1/2 p-3 rounded-full bg-white/80 hover:bg-white text-gray-800 shadow-md transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-green-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </button>
                    <button
                        class="next-btn absolute top-1/2 right-4 transform -translate-y-1/2 p-3 rounded-full bg-white/80 hover:bg-white text-gray-800 shadow-md transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-green-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>

                    <!-- Dots Navigation -->
                    <div class="flex justify-center space-x-2 mt-4">
                        <button class="carousel-dot w-3 h-3 rounded-full transition-all duration-300 bg-gray-300"
                            data-index="0"></button>
                        <button class="carousel-dot w-3 h-3 rounded-full transition-all duration-300 bg-gray-300"
                            data-index="1"></button>
                        <button class="carousel-dot w-3 h-3 rounded-full transition-all duration-300 bg-gray-300"
                            data-index="2"></button>
                        <button class="carousel-dot w-3 h-3 rounded-full transition-all duration-300 bg-gray-300"
                            data-index="3"></button>
                        <button class="carousel-dot w-3 h-3 rounded-full transition-all duration-300 bg-green-600"
                            data-index="4"></button>
                    </div>
                </div>
            </div>

            <!-- Updated Product Highlights -->
            <div class="mt-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 max-w-6xl mx-auto">
                <a href="https://wa.me/+256776483063?text=Hello%2C+I+want+to+subscribe+to+Weather+Alerts+via+FIASS."
                    class="group relative bg-white rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer"
                    target="_blank" onclick="goToSlide(0)">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-green-600/10 to-green-600/30 opacity-0 group-hover:opacity-100 rounded-2xl transition-opacity duration-300">
                    </div>
                    <div class="relative">
                        <img src="assets/van-2.jpg" alt="Weather Alerts"
                            class="w-full h-40 object-cover rounded-lg mb-4 transition-transform duration-300 group-hover:scale-105">
                        <div class="flex flex-col items-center text-center">
                            <div class="bg-green-600 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4M3 7l9 4 9-4"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-heading font-semibold text-gray-800">Weather Alerts</h4>
                            <p class="text-sm text-green-600 font-medium mt-2 group-hover:text-green-700">Subscribe via
                                WhatsApp</p>
                        </div>
                    </div>
                </a>
                <a href="https://wa.me/+256776483063?text=Hello%2C+I+want+to+subscribe+to+Market+Prices+via+FIASS."
                    class="group relative bg-white rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer"
                    target="_blank" onclick="goToSlide(1)">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-green-600/10 to-green-600/30 opacity-0 group-hover:opacity-100 rounded-2xl transition-opacity duration-300">
                    </div>
                    <div class="relative">
                        <img src="assets/coffee.webp" alt="Market Prices"
                            class="w-full h-40 object-cover rounded-lg mb-4 transition-transform duration-300 group-hover:scale-105">
                        <div class="flex flex-col items-center text-center">
                            <div class="bg-amber-600 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4M3 7l9 4 9-4"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-heading font-semibold text-gray-800">Market Prices</h4>
                            <p class="text-sm text-green-600 font-medium mt-2 group-hover:text-green-700">Subscribe via
                                WhatsApp</p>
                        </div>
                    </div>
                </a>
                <a href="https://wa.me/+256776483063?text=Hello%2C+I+want+to+subscribe+to+Pest+Advisories+via+FIASS."
                    class="group relative bg-white rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer"
                    target="_blank" onclick="goToSlide(2)">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-green-600/10 to-green-600/30 opacity-0 group-hover:opacity-100 rounded-2xl transition-opacity duration-300">
                    </div>
                    <div class="relative">
                        <img src="assets/maize-1.jpg" alt="Pest Advisories"
                            class="w-full h-40 object-cover rounded-lg mb-4 transition-transform duration-300 group-hover:scale-105">
                        <div class="flex flex-col items-center text-center">
                            <div class="bg-yellow-500 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4M3 7l9 4 9-4"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-heading font-semibold text-gray-800">Pest & Disease Advisories</h4>
                            <p class="text-sm text-green-600 font-medium mt-2 group-hover:text-green-700">Subscribe via
                                WhatsApp</p>
                        </div>
                    </div>
                </a>
                <a href="https://wa.me/+256776483063?text=Hello%2C+I+want+to+subscribe+to+Farming+Best+Practices+via+FIASS."
                    class="group relative bg-white rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer"
                    target="_blank" onclick="goToSlide(3)">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-green-600/10 to-green-600/30 opacity-0 group-hover:opacity-100 rounded-2xl transition-opacity duration-300">
                    </div>
                    <div class="relative">
                        <img src="assets/coco-1.jpg" alt="Best Practices"
                            class="w-full h-40 object-cover rounded-lg mb-4 transition-transform duration-300 group-hover:scale-105">
                        <div class="flex flex-col items-center text-center">
                            <div class="bg-amber-800 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4M3 7l9 4 9-4"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-heading font-semibold text-gray-800">Farming Best Practices</h4>
                            <p class="text-sm text-green-600 font-medium mt-2 group-hover:text-green-700">Subscribe via
                                WhatsApp</p>
                        </div>
                    </div>
                </a>
                <a href="https://wa.me/+256776483063?text=Hello%2C+I+want+to+join+the+Community+Forums+via+FIASS."
                    class="group relative bg-white rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer"
                    target="_blank" onclick="goToSlide(4)">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-green-600/10 to-green-600/30 opacity-0 group-hover:opacity-100 rounded-2xl transition-opacity duration-300">
                    </div>
                    <div class="relative">
                        <img src="assets/12.jpg" alt="Community Support"
                            class="w-full h-40 object-cover rounded-lg mb-4 transition-transform duration-300 group-hover:scale-105">
                        <div class="flex flex-col items-center text-center">
                            <div class="bg-gray-600 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4M3 7l9 4 9-4"></path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-heading font-semibold text-gray-800">Community Forums</h4>
                            <p class="text-sm text-green-600 font-medium mt-2 group-hover:text-green-700">Subscribe via
                                WhatsApp</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- JavaScript for Carousel -->
            <script>
                const carouselInner = document.querySelector('.carousel-inner');
                const carouselItems = document.querySelectorAll('.carousel-item');
                const prevBtn = document.querySelector('.prev-btn');
                const nextBtn = document.querySelector('.next-btn');
                const dots = document.querySelectorAll('.carousel-dot');
                let currentIndex = 0;
                let autoplayTimer = null;

                function updateCarousel() {
                    carouselInner.style.transform = `translateX(-${currentIndex * 100}%)`;
                    dots.forEach((dot, index) => {
                        dot.classList.toggle('bg-green-600', index === currentIndex);
                        dot.classList.toggle('bg-gray-300', index !== currentIndex);
                    });
                }

                function nextSlide() {
                    currentIndex = (currentIndex + 1) % carouselItems.length;
                    updateCarousel();
                }

                function prevSlide() {
                    currentIndex = (currentIndex - 1 + carouselItems.length) % carouselItems.length;
                    updateCarousel();
                }

                function goToSlide(index) {
                    currentIndex = index;
                    updateCarousel();
                    clearInterval(autoplayTimer);
                    autoplayTimer = setInterval(nextSlide, 6000);
                }

                prevBtn.addEventListener('click', prevSlide);
                nextBtn.addEventListener('click', nextSlide);
                dots.forEach((dot, index) => {
                    dot.addEventListener('click', () => goToSlide(index));
                });

                // Autoplay
                autoplayTimer = setInterval(nextSlide, 6000);

                // Pause autoplay on hover
                document.querySelector('.carousel').addEventListener('mouseenter', () => clearInterval(autoplayTimer));
                document.querySelector('.carousel').addEventListener('mouseleave', () => {
                    autoplayTimer = setInterval(nextSlide, 6000);
                });
            </script>

            <!-- Updated CSS for Carousel and Product Highlights -->
            <style>
                .carousel {
                    position: relative;
                }

                .carousel-inner {
                    display: flex;
                    width: 100%;
                }

                .carousel-item {
                    flex: 0 0 100%;
                }

                .animate-blob {
                    animation: blob 7s infinite;
                }

                .animation-delay-2000 {
                    animation-delay: 2s;
                }

                @keyframes blob {

                    0%,
                    100% {
                        transform: translate(0, 0) scale(1);
                    }

                    25% {
                        transform: translate(20px, 20px) scale(1.1);
                    }

                    50% {
                        transform: translate(-20px, 20px) scale(0.9);
                    }

                    75% {
                        transform: translate(20px, -20px) scale(1.05);
                    }
                }

                @keyframes pulse {

                    0%,
                    100% {
                        transform: scale(1);
                    }

                    50% {
                        transform: scale(1.2);
                    }
                }

                /* Enhanced Product Card Styles */
                .group:hover .bg-gradient-to-r {
                    background-image: linear-gradient(to right, rgba(34, 197, 94, 0.1), rgba(34, 197, 94, 0.3));
                }

                .group {
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                }

                .group:hover {
                    transform: translateY(-8px);
                    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
                }

                .rounded-2xl {
                    border-radius: 1rem;
                }

                .text-green-600 {
                    color: #22c55e;
                }

                .group-hover\:text-green-700:hover {
                    color: #15803d;
                }
            </style>
        </div>
    </section>
    <section class="bg-white py-16 relative overflow-hidden">
        <!-- Background Blob Animations -->
        <div class="absolute top-0 left-0 w-64 h-64 bg-green-200 rounded-full opacity-20 animate-blob"></div>
        <div
            class="absolute bottom-0 right-0 w-80 h-80 bg-green-300 rounded-full opacity-20 animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute top-1/2 left-1/4 w-48 h-48 bg-green-400 rounded-full opacity-20 animate-blob animation-delay-4000">
        </div>

        <div class="container mx-auto px-4 max-w-screen-xl">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 font-heading mb-4">Advisory Resources
                </h2>
                <p class="text-lg text-gray-600 font-body max-w-2xl mx-auto leading-relaxed">
                    Discover our range of high-quality agricultural advisories, sourced from experts and crafted to meet local farmer needs.
                    Elevate your farming practices with timely advisories and support from FIASS.
                </p>
            </div>

            <!-- Product Cards (Desktop Grid, Mobile Carousel) -->
            <div
                class="owl-carousel owl-theme lg:grid lg:grid-cols-3 lg:gap-8 lg:owl-carousel-hidden owl-loaded owl-drag">
                <!-- Feature 1: Weather Alerts -->


                <!-- Feature 2: Market Prices -->


                <!-- Feature 3: Pest Advisories -->


                <!-- Feature 4: Best Practices -->


                <!-- Feature 5: Community Support -->


                <!-- Feature 6: Technical Guidance -->

                <div class="owl-stage-outer">
                    <div class="owl-stage"
                        style="transform: translate3d(-3354px, 0px, 0px); transition: 0.25s; width: 5032px;">
                        <div class="owl-item cloned" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/coffee.webp"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Market Information">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Market Price Updates</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Stay informed with the latest market prices for crops in Gomba District to negotiate better deals.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="owl-item cloned" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/beans.avif"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Agro-Inputs">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Agro-Input Suppliers</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Connect with verified suppliers of seeds, fertilizers, and tools in your area.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="owl-item cloned" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/coco-2.webp"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Climate Smart Farming">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Climate Smart Farming</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Learn techniques to adapt your farming practices to changing weather patterns.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="owl-item" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/van-2.jpg"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Weather Forecasts">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Weather Forecasting</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Access localized weather forecasts to plan planting and harvesting effectively.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="owl-item" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/coco-1.jpg"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Pest Management">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Pest Management</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Receive alerts and actionable advice to control pests and minimize crop loss.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="owl-item" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/maize-1.jpg"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Livestock Care">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Livestock Care</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Get expert veterinary advice and tips for maintaining healthy livestock in Gomba.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="owl-item" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/coffee.webp"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Market Information">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Market Price Updates</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Stay informed with the latest market prices for crops in Gomba District to negotiate better deals.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="owl-item" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/beans.avif"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Agro-Inputs">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Agro-Input Suppliers</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Connect with verified suppliers of seeds, fertilizers, and tools in your area.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="owl-item active" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/coco-2.webp"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Climate Smart Farming">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Climate Smart Farming</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Learn techniques to adapt your farming practices to changing weather patterns.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="owl-item cloned active" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/van-2.jpg"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Weather Forecasts">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Weather Forecasting</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Access localized weather forecasts to plan planting and harvesting effectively.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="owl-item cloned active" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/coco-1.jpg"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Pest Management">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Pest Management</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Receive alerts and actionable advice to control pests and minimize crop loss.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="owl-item cloned" style="width: 409.333px; margin-right: 10px;">
                            <div
                                class="group relative bg-gray-50 rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                                <div class="relative">
                                    <img src="assets/maize-1.jpg"
                                        class="w-full h-64 object-cover brightness-105 contrast-110 saturate-125 transition-transform duration-300 group-hover:scale-105"
                                        alt="Livestock Care">
                                    <div
                                        class="absolute inset-0 bg-green-600 opacity-0 group-hover:opacity-20 transition-opacity duration-300">
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">Livestock Care</h3>
                                    <p class="text-gray-600 font-body mb-4">
                                        Get expert veterinary advice and tips for maintaining healthy livestock in Gomba.
                                    </p>
                                    <a href="#"
                                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300">
                                        Learn More
                                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev"><span
                            aria-label="Previous">‹</span></button><button type="button" role="presentation"
                        class="owl-next"><span aria-label="Next">›</span></button></div>
                <div class="owl-dots"><button role="button" class="owl-dot"><span></span></button><button role="button"
                        class="owl-dot active"><span></span></button></div>
            </div>
        </div>

        <style>
            /* Hide Owl Carousel styles on desktop */
            @media (min-width: 1024px) {

                .lg\:owl-carousel-hidden .owl-nav,
                .lg\:owl-carousel-hidden .owl-dots {
                    display: none !important;
                }
            }
        </style>
    </section>

    <section class="bg-gradient-to-b from-white to-green-50 py-20 relative overflow-hidden">
        <!-- Background Blob Animations -->
        <div class="absolute top-0 left-0 w-72 h-72 bg-green-200 rounded-full opacity-20 animate-blob"></div>
        <div
            class="absolute bottom-0 right-0 w-96 h-96 bg-green-300 rounded-full opacity-20 animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute top-1/3 left-1/3 w-56 h-56 bg-green-400 rounded-full opacity-20 animate-blob animation-delay-4000">
        </div>

        <div class="container mx-auto px-4 max-w-screen-xl">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 font-heading mb-4">
                    Why Choose FIASS
                </h2>
                <p class="text-lg text-gray-600 font-body max-w-2xl mx-auto leading-relaxed">
                    Partner with us for premium agricultural products backed
                    by quality, sustainability, and global expertise. Discover what sets us
                    apart.
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <!-- Feature 1: Premium Quality -->
                <div
                    class="group relative bg-white rounded-xl shadow-md p-8 text-center transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                    <div
                        class="w-16 h-16 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition-all duration-300 animate-spin-slow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-award">
                            <circle cx="12" cy="8" r="7"></circle>
                            <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Localized Advisories</h3>
                    <p class="text-gray-600 font-body text-base">
                        Our advisories, from weather to pest control, meet stringent
                        international standards, ensuring exceptional quality for your
                        business.
                    </p>
                </div>

                <!-- Feature 2: Sustainable Sourcing -->
                <div
                    class="group relative bg-white rounded-xl shadow-md p-8 text-center transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                    <div
                        class="w-16 h-16 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition-all duration-300 animate-spin-slow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-leaf">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z">
                            </path>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 12 10"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Sustainability Focus</h3>
                    <p class="text-gray-600 font-body text-base">
                        We partner with local farmers to source products
                        responsibly, promoting eco-friendly practices and community growth.
                    </p>
                </div>

                <!-- Feature 3: Global Reach -->
                <div
                    class="group relative bg-white rounded-xl shadow-md p-8 text-center transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                    <div
                        class="w-16 h-16 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition-all duration-300 animate-spin-slow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-globe">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" x2="22" y1="12" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10"></path>
                            <path d="M12 2a15.3 15.3 0 0 0-4 10 15.3 15.3 0 0 0 4 10"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">District-Wide Coverage</h3>
                    <p class="text-gray-600 font-body text-base">
                        Our efficient advisory process delivers high-quality
                        products to markets worldwide, ensuring reliability and trust.
                    </p>
                </div>

                <!-- Feature 4: Rigorous Quality Control -->
                <div
                    class="group relative bg-white rounded-xl shadow-md p-8 text-center transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                    <div
                        class="w-16 h-16 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition-all duration-300 animate-spin-slow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-check-circle">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Verified Information</h3>
                    <p class="text-gray-600 font-body text-base">
                        Every product undergoes strict quality checks to guarantee consistency and excellence in every
                        update.
                    </p>
                </div>

                <!-- Feature 5: Customer-Centric Approach -->
                <div
                    class="group relative bg-white rounded-xl shadow-md p-8 text-center transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                    <div
                        class="w-16 h-16 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition-all duration-300 animate-spin-slow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-users">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Farmer-Centric Approach</h3>
                    <p class="text-gray-600 font-body text-base">
                        We prioritize your needs, offering tailored solutions and exceptional support to build lasting
                        partnerships.
                    </p>
                </div>

                <!-- Feature 6: Expert Team -->
                <div
                    class="group relative bg-white rounded-xl shadow-md p-8 text-center transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                    <div
                        class="w-16 h-16 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition-all duration-300 animate-spin-slow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-briefcase">
                            <rect width="20" height="14" x="2" y="7" rx="2" ry="2"></rect>
                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 font-heading mb-3">Expert Team</h3>
                    <p class="text-gray-600 font-body text-base">
                        Our experienced team ensures seamless operations,
                        from information to advisory, delivering excellence every step of the way.
                    </p>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="text-center">
                <a href="#"
                    class="inline-flex items-center px-8 py-4 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300 text-lg">
                    Get Advisory Support
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <section class="bg-gradient-to-r from-white to-green-50 py-20 relative overflow-hidden">
        <!-- Background Blob Animations -->
        <div class="absolute top-0 left-0 w-80 h-80 bg-green-200 rounded-full opacity-20 animate-blob"></div>
        <div
            class="absolute bottom-0 right-0 w-96 h-96 bg-green-300 rounded-full opacity-20 animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute top-1/2 left-1/4 w-64 h-64 bg-green-400 rounded-full opacity-20 animate-blob animation-delay-4000">
        </div>

        <div class="container mx-auto px-4 max-w-screen-xl">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 font-heading mb-4">
                    Our Process
                </h2>
                <p class="text-lg text-gray-600 font-body max-w-2xl mx-auto leading-relaxed">
                    Connecting stakeholders seamlessly to ensure reliable information flow across the district.
                </p>
            </div>

            <!-- Horizontal Timeline -->
            <div class="relative">
                <!-- Timeline Connector Line -->
                <div class="hidden lg:block absolute top-16 left-0 w-full h-1 bg-green-600"></div>

                <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 lg:gap-4">
                    <!-- Step 1: Meeting Suppliers -->
                    <div class="relative flex flex-col items-center text-center group">
                        <div
                            class="w-20 h-20 rounded-full bg-green-600 text-white flex items-center justify-center mb-6 z-10 animate-pulse-grow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-handshake">
                                <path d="m11 17 2 2a1 1 0 1 0 3-3"></path>
                                <path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88"></path>
                                <path d="m5 5 2.5 2.5a1 1 0 0 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88"></path>
                                <path d="m2 2 2 2"></path>
                                <path d="m8 8 2 2"></path>
                                <path d="m14 14 2 2"></path>
                                <path d="m8 8 3 3"></path>
                            </svg>
                        </div>
                        <div
                            class="bg-white rounded-lg shadow-md p-6 transition-all duration-300 group-hover:shadow-xl group-hover:-translate-y-2">
                            <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">1. Registration</h3>
                            <p class="text-gray-600 font-body text-base">
                                Users register on the platform to join the digital community of Gomba District farmers and experts.
                            </p>
                        </div>
                    </div>

                    <!-- Step 2: Product Selection -->
                    <div class="relative flex flex-col items-center text-center group">
                        <div
                            class="w-20 h-20 rounded-full bg-green-600 text-white flex items-center justify-center mb-6 z-10 animate-pulse-grow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-search">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" x2="16.65" y1="21" y2="16.65"></line>
                            </svg>
                        </div>
                        <div
                            class="bg-white rounded-lg shadow-md p-6 transition-all duration-300 group-hover:shadow-xl group-hover:-translate-y-2">
                            <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">2. Extension Updates</h3>
                            <p class="text-gray-600 font-body text-base">
                                District agricultural officers broadcast timely alerts, weather updates, and market prices.
                            </p>
                        </div>
                    </div>

                    <!-- Step 3: Quality Control -->
                    <div class="relative flex flex-col items-center text-center group">
                        <div
                            class="w-20 h-20 rounded-full bg-green-600 text-white flex items-center justify-center mb-6 z-10 animate-pulse-grow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-check-circle">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>
                        <div
                            class="bg-white rounded-lg shadow-md p-6 transition-all duration-300 group-hover:shadow-xl group-hover:-translate-y-2">
                            <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">3. Access Info</h3>
                            <p class="text-gray-600 font-body text-base">
                                Farmers receive updates directly on their devices, enabling quick action and informed decisions.
                            </p>
                        </div>
                    </div>

                    <!-- Step 4: advisory process -->
                    <div class="relative flex flex-col items-center text-center group">
                        <div
                            class="w-20 h-20 rounded-full bg-green-600 text-white flex items-center justify-center mb-6 z-10 animate-pulse-grow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-truck">
                                <path d="M10 17h4V5H2v12h3"></path>
                                <path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5"></path>
                                <path d="M14 17h7"></path>
                                <circle cx="7.5" cy="17" r="2.5"></circle>
                                <circle cx="17.5" cy="17" r="2.5"></circle>
                            </svg>
                        </div>
                        <div
                            class="bg-white rounded-lg shadow-md p-6 transition-all duration-300 group-hover:shadow-xl group-hover:-translate-y-2">
                            <h3 class="text-xl font-semibold text-gray-800 font-heading mb-2">4. Feedback</h3>
                            <p class="text-gray-600 font-body text-base">
                                Farmers can ask questions and share experiences, fostering a responsive and continuously improving system.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="text-center mt-16">
                <a href="#"
                    class="inline-flex items-center px-8 py-4 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300 text-lg">
                    Partner with Us Today
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>

        <style>
            /* Custom Animation for Pulse and Grow Effect */
            @keyframes pulse-grow {

                0%,
                100% {
                    transform: scale(1);
                    opacity: 1;
                }

                50% {
                    transform: scale(1.15);
                    opacity: 0.9;
                }
            }

            .animate-pulse-grow {
                animation: pulse-grow 2s ease-in-out infinite;
            }

            /* Responsive Adjustments for Mobile */
            @media (max-width: 1023px) {
                .lg\:grid-cols-4 {
                    grid-template-columns: 1fr;
                }

                .lg\:block {
                    display: none;
                }
            }
        </style>
    </section>

    <section class="py-20 bg-gradient-to-br from-green-900 to-green-700 relative overflow-hidden">
        <!-- Background decorations -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden">
            <div
                class="absolute top-0 left-0 w-96 h-96 bg-green-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
            </div>
            <div
                class="absolute bottom-0 right-0 w-96 h-96 bg-green-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
            </div>
            <div
                class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-green-400 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-pulse">
            </div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16">
                <span
                    class="inline-block px-3 py-1 bg-white/10 text-white font-medium rounded-full text-sm mb-4 backdrop-blur-sm">TESTIMONIALS</span>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Trusted by Global Partners</h2>
                <p class="text-lg text-green-200 max-w-2xl mx-auto">Hear
                    from farmers about how FIASS delivers
                    premium agricultural products with unmatched quality and reliability.</p>
            </div>

            <!-- Alpine.js Testimonial Slider -->
            <div class="max-w-5xl mx-auto" x-data="{ 
                activeSlide: 0,
                totalSlides: 3,
                autoplay: true,
                interval: 5000,
                init() {
                    if (this.autoplay) {
                        this.autoplayTimer = setInterval(() =&gt; {
                            this.nextSlide();
                        }, this.interval);
                    }
                },
                nextSlide() {
                    this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                },
                prevSlide() {
                    this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                },
                goToSlide(index) {
                    this.activeSlide = index;
                    if (this.autoplay) {
                        clearInterval(this.autoplayTimer);
                        this.autoplayTimer = setInterval(() =&gt; {
                            this.nextSlide();
                        }, this.interval);
                    }
                }
             }" @keydown.arrow-right.window="nextSlide()" @keydown.arrow-left.window="prevSlide()">

                <!-- Main Slider -->
                <div class="relative">
                    <!-- Testimonial Cards Container -->
                    <div class="overflow-hidden">
                        <div class="flex transition-transform duration-500 ease-in-out"
                            :style="`transform: translateX(-${activeSlide * 100}%)`" style="transform: translateX(-0%)">

                            <!-- Slide 1 (Cards 1-2) -->
                            <div class="w-full flex-shrink-0 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Testimonial 1 -->
                                <div
                                    class="bg-white/10 backdrop-blur-sm rounded-xl p-6 shadow-xl border border-white/20 transform transition-all duration-300 hover:scale-105 h-full flex flex-col">
                                    <div class="flex items-center mb-6">
                                        <div
                                            class="w-12 h-12 rounded-full bg-green-700 flex items-center justify-center mr-4 border-2 border-green-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-bold">Michael T.</h4>
                                            <p class="text-green-300 text-sm">Planting Expert, Gomba, 2024</p>
                                        </div>
                                    </div>
                                    <p class="text-gray-200 mb-6 italic flex-grow">"FIASS timely weather alerts have elevated our planting strategies.
                                        Their consistent quality and reliable delivery are unmatched."</p>
                                    <div class="flex text-yellow-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Testimonial 2 -->
                                <div
                                    class="bg-white/10 backdrop-blur-sm rounded-xl p-6 shadow-xl border border-white/20 transform transition-all duration-300 hover:scale-105 h-full flex flex-col">
                                    <div class="flex items-center mb-6">
                                        <div
                                            class="w-12 h-12 rounded-full bg-green-700 flex items-center justify-center mr-4 border-2 border-green-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-bold">Aisha K.</h4>
                                            <p class="text-green-300 text-sm">Farmer, Gomba District, 2024</p>
                                        </div>
                                    </div>
                                    <p class="text-gray-200 mb-6 italic flex-grow">"The
                                        market prices from FIASS are exceptional. Their efficient advisory delivery ensures timely decisions, strengthening our farm's income
                                        chain."</p>
                                    <div class="flex text-yellow-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Slide 2 (Cards 3-4) -->
                            <div class="w-full flex-shrink-0 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Testimonial 3 -->
                                <div
                                    class="bg-white/10 backdrop-blur-sm rounded-xl p-6 shadow-xl border border-white/20 transform transition-all duration-300 hover:scale-105 h-full flex flex-col">
                                    <div class="flex items-center mb-6">
                                        <div
                                            class="w-12 h-12 rounded-full bg-green-700 flex items-center justify-center mr-4 border-2 border-green-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-bold">Carlos R.</h4>
                                            <p class="text-green-300 text-sm">Extension Officer, Gomba, 2024</p>
                                        </div>
                                    </div>
                                    <p class="text-gray-200 mb-6 italic flex-grow">"FIASS
                                        FIASS’s top-grade advisories meet our farming standards.
                                        Their sustainable sourcing practices align perfectly with our values."</p>
                                    <div class="flex text-yellow-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Testimonial 4 -->
                                <div
                                    class="bg-white/10 backdrop-blur-sm rounded-xl p-6 shadow-xl border border-white/20 transform transition-all duration-300 hover:scale-105 h-full flex flex-col">
                                    <div class="flex items-center mb-6">
                                        <div
                                            class="w-12 h-12 rounded-full bg-green-700 flex items-center justify-center mr-4 border-2 border-green-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-bold">Li Wei</h4>
                                            <p class="text-green-300 text-sm">Agricultural Researcher, MUBS, 2024</p>
                                        </div>
                                    </div>
                                    <p class="text-gray-200 mb-6 italic flex-grow">"The
                                        quality of FIASS’s extension guidance is outstanding. Their
                                        customer-centric approach makes them a trusted partner for our
                                        business."</p>
                                    <div class="flex text-yellow-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Slide 3 (Cards 5-6) -->
                            <div class="w-full flex-shrink-0 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Testimonial 5 -->
                                <div
                                    class="bg-white/10 backdrop-blur-sm rounded-xl p-6 shadow-xl border border-white/20 transform transition-all duration-300 hover:scale-105 h-full flex flex-col">
                                    <div class="flex items-center mb-6">
                                        <div
                                            class="w-12 h-12 rounded-full bg-green-700 flex items-center justify-center mr-4 border-2 border-green-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-bold">Emma L.</h4>
                                            <p class="text-green-300 text-sm">Local Farmer, Gomba District, 2024</p>
                                        </div>
                                    </div>
                                    <p class="text-gray-200 mb-6 italic flex-grow">"FIASS
                                        FIASS’s rigorous quality control ensures we receive flawless products
                                        every time. Their weather and pest alerts are a hit with our farmers."</p>
                                    <div class="flex text-yellow-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Testimonial 6 -->
                                <div
                                    class="bg-white/10 backdrop-blur-sm rounded-xl p-6 shadow-xl border border-white/20 transform transition-all duration-300 hover:scale-105 h-full flex flex-col">
                                    <div class="flex items-center mb-6">
                                        <div
                                            class="w-12 h-12 rounded-full bg-green-700 flex items-center justify-center mr-4 border-2 border-green-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="text-white">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-bold">John M.</h4>
                                            <p class="text-green-300 text-sm">Community Leader, Gomba, 2024</p>
                                        </div>
                                    </div>
                                    <p class="text-gray-200 mb-6 italic flex-grow">"FIASS
                                        FIASS’s sustainable practices and high-quality products make them our
                                        preferred partner. Their information services are exceptional."</p>
                                    <div class="flex text-yellow-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                            fill="currentColor">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                            </polygon>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Arrows -->
                    <div class="flex justify-between items-center mt-8">
                        <button @click="prevSlide()"
                            class="bg-white/10 hover:bg-white/20 text-white rounded-full p-3 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:ring-offset-green-900 transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7"></path>
                            </svg>
                            <span class="sr-only">Previous</span>
                        </button>

                        <!-- Dots Indicator -->
                        <div class="flex space-x-2">
                            <template x-for="(slide, index) in totalSlides" :key="index">
                                <button @click="goToSlide(index)"
                                    :class="{'bg-white': activeSlide === index, 'bg-white/30': activeSlide !== index}"
                                    class="w-3 h-3 rounded-full focus:outline-none focus:ring-2 focus:ring-green-500 transition-all duration-300"
                                    :aria-label="`Go to slide ${index + 1}`">
                                </button>
                            </template><button @click="goToSlide(index)"
                                :class="{'bg-white': activeSlide === index, 'bg-white/30': activeSlide !== index}"
                                class="w-3 h-3 rounded-full focus:outline-none focus:ring-2 focus:ring-green-500 transition-all duration-300 bg-white"
                                :aria-label="`Go to slide ${index + 1}`" aria-label="Go to slide 1">
                            </button><button @click="goToSlide(index)"
                                :class="{'bg-white': activeSlide === index, 'bg-white/30': activeSlide !== index}"
                                class="w-3 h-3 rounded-full focus:outline-none focus:ring-2 focus:ring-green-500 transition-all duration-300 bg-white/30"
                                :aria-label="`Go to slide ${index + 1}`" aria-label="Go to slide 2">
                            </button><button @click="goToSlide(index)"
                                :class="{'bg-white': activeSlide === index, 'bg-white/30': activeSlide !== index}"
                                class="w-3 h-3 rounded-full focus:outline-none focus:ring-2 focus:ring-green-500 transition-all duration-300 bg-white/30"
                                :aria-label="`Go to slide ${index + 1}`" aria-label="Go to slide 3">
                            </button>
                        </div>

                        <button @click="nextSlide()"
                            class="bg-white/10 hover:bg-white/20 text-white rounded-full p-3 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:ring-offset-green-900 transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                            <span class="sr-only">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?> <!-- Preloader start -->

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
        $(document).ready(function () {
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
            });

            counters.forEach(counter => observer.observe(counter));
        });
    </script>


</body>

</html>
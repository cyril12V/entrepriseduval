<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Entreprise Duval - Couvreur & Rénovation à Pacy sur Eure. Experts en travaux de toiture, rénovation complète, restauration de longère, réparation, nettoyage et démoussage de toiture, ravalement, peinture et maçonnerie dans les départements 27, 61, 76 et 14.">
    <meta name="keywords" content="couvreur, rénovation, restauration longère, toiture, ardoise, tuile, démoussage, ravalement, façade, rénovation complète, charpente, Pacy-sur-Eure, Eure, Normandie">
    <meta name="author" content="Entreprise Duval">
    <meta name="robots" content="index, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:title" content="Entreprise Duval - Couvreur & Rénovation en Normandie">
    <meta property="og:description" content="Experts en travaux de toiture, rénovation complète, restauration de longère et maçonnerie. Devis gratuit au 07 80 22 96 71.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://duval-entreprise.fr">
    <meta property="og:image" content="https://duval-entreprise.fr/images/photos/logo_ed.png">
    
    <title>Entreprise Duval - Artisan Couvreur, Rénovation et Restauration à Pacy sur Eure | Toiture, Rénovation, Maçonnerie</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/photos/logo_ed_bleu.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/photos/logo_ed_bleu.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/photos/logo_ed_bleu.png') }}">

    <!-- Autres méta-tags pour SEO -->
    <link rel="canonical" href="https://duval-entreprise.fr">
    
    <!-- Préconnexions DNS pour optimiser les performances -->
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:400,500,600,700|open-sans:400,500,600,700" rel="stylesheet" />
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A', // bleu foncé
                        secondary: '#3B82F6', // bleu clair
                        accent: '#F59E0B', // orangé/ocre
                    },
                    fontFamily: {
                        'sans': ['Montserrat', 'sans-serif'],
                        'body': ['Open Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Balisage Schema.org pour les entreprises locales -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "Entreprise Duval",
      "image": "https://duval-entreprise.fr/images/photos/logo_ed.png",
      "url": "https://duval-entreprise.fr",
      "telephone": "+33780229671",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "",
        "addressLocality": "Pacy-sur-Eure",
        "postalCode": "27120",
        "addressCountry": "FR"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": 49.017242,
        "longitude": 1.363278
      },
      "priceRange": "€€-€€€",
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday",
          "Sunday"
        ],
        "opens": "08:00",
        "closes": "19:00"
      },
      "areaServed": [
        {
          "@type": "GeoCircle",
          "geoMidpoint": {
            "@type": "GeoCoordinates",
            "latitude": 49.017242,
            "longitude": 1.363278
          },
          "geoRadius": "100000",
          "description": "Eure (27), Orne (61), Seine-Maritime (76), Calvados (14)"
        }
      ],
      "sameAs": [
        "https://www.facebook.com/entrepriseduval",
        "https://www.instagram.com/entrepriseduval"
      ]
    }
    </script>
</head>
<body class="antialiased bg-gray-100 font-sans">
    <!-- Navbar -->
    <header class="relative" x-data="{ isOpen: false }">
        <!-- Desktop Navigation -->
        <nav class="bg-primary text-white shadow-lg">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <!-- Logo et Nom de l'entreprise -->
                    <div class="flex items-center">
                        <div class="flex-shrink-0 flex items-center">
                            <!-- Logo -->
                            <img src="{{ asset('images/photos/logo_ed.png') }}" alt="Logo Entreprise Duval" class="w-10 h-10 mr-2">
                            <div>
                                <h1 class="text-xl font-bold">Entreprise Duval</h1>
                                <p class="text-xs text-gray-300 hidden sm:block">Couvreur & Rénovation à Pacy sur Eure</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Navigation principale (desktop) -->
                    <div class="hidden md:flex md:items-center md:space-x-6">
                        <a href="#about" class="text-white hover:text-accent transition duration-200 px-2 py-1 font-medium">À propos</a>
                        <a href="#services" class="text-white hover:text-accent transition duration-200 px-2 py-1 font-medium">Nos services</a>
                        <a href="#projects" class="text-white hover:text-accent transition duration-200 px-2 py-1 font-medium">Nos chantiers</a>
                        <a href="#specialties" class="text-white hover:text-accent transition duration-200 px-2 py-1 font-medium">Nos spécialités</a>
                        <a href="#reviews" class="text-white hover:text-accent transition duration-200 px-2 py-1 font-medium">Avis</a>
                        <a href="#contact" class="text-white hover:text-accent transition duration-200 px-2 py-1 font-medium">Contact</a>
                    </div>
                    
                    <!-- Téléphone et Bouton Mobile -->
                    <div class="flex items-center">
                        <!-- Téléphone (visible uniquement sur desktop) -->
                        <a href="tel:+33780229671" class="hidden lg:flex items-center text-white hover:text-accent transition duration-200 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>07 80 22 96 71</span>
                        </a>
                        
                        <!-- Bouton hamburger pour mobile -->
                        <button @click="isOpen = !isOpen" class="md:hidden flex items-center p-2 rounded-md text-white hover:text-accent focus:outline-none">
                            <svg x-show="!isOpen" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <svg x-show="isOpen" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Navigation mobile -->
        <div x-show="isOpen" @click.away="isOpen = false" class="md:hidden absolute z-50 w-full bg-primary shadow-lg" style="display: none;">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#about" class="block px-3 py-2 text-white hover:bg-secondary hover:text-white rounded-md">À propos</a>
                <a href="#services" class="block px-3 py-2 text-white hover:bg-secondary hover:text-white rounded-md">Nos services</a>
                <a href="#projects" class="block px-3 py-2 text-white hover:bg-secondary hover:text-white rounded-md">Nos chantiers</a>
                <a href="#specialties" class="block px-3 py-2 text-white hover:bg-secondary hover:text-white rounded-md">Nos spécialités</a>
                <a href="#reviews" class="block px-3 py-2 text-white hover:bg-secondary hover:text-white rounded-md">Avis</a>
                <a href="#contact" class="block px-3 py-2 text-white hover:bg-secondary hover:text-white rounded-md">Contact</a>
                <a href="tel:+33780229671" class="flex items-center px-3 py-2 text-white hover:bg-secondary hover:text-white rounded-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>07 80 22 96 71</span>
                </a>
            </div>
        </div>
        
        <!-- Barre d'information -->
        <div class="bg-accent text-white px-4 py-2 text-sm">
            <div class="container mx-auto flex flex-col md:flex-row justify-between items-center">
                <div class="mb-2 md:mb-0">
                    <span class="font-semibold">Zones d'intervention :</span> Eure (27), Orne (61), Seine-Maritime (76), Calvados (14)
                </div>
                <div class="flex items-center space-x-4">
                    <a href="mailto:duvalthierry860@gmail.com" class="hover:underline flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        duvalthierry860@gmail.com
                    </a>
                    <span class="hidden md:inline">|</span>
                    <span class="hidden md:flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Pacy-sur-Eure 27120
                    </span>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Contenu principal -->
    <main>
        <!-- Section À Propos -->
        <section id="about" class="py-16 bg-white">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre de section avec style élégant -->
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-primary mb-2">À propos de l'Entreprise Duval</h2>
                    <div class="flex justify-center items-center gap-2">
                        <div class="h-1 w-12 bg-accent"></div>
                        <span class="text-accent font-medium text-lg">Notre histoire</span>
                        <div class="h-1 w-12 bg-accent"></div>
                    </div>
                </div>
                
                <!-- Contenu Principal -->
                <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-16">
                    <!-- Image du côté gauche en desktop, en haut en mobile -->
                    <div class="lg:w-1/2 relative">
                        <div class="w-full h-full p-2 bg-white shadow-xl rounded-lg transform rotate-1 absolute -right-3 -bottom-3 z-0"></div>
                        <img src="{{ asset('images/photos/photo_accueil.webp') }}" 
                             alt="Artisans de l'Entreprise Duval - Couvreur à Pacy-sur-Eure" 
                             class="w-full h-auto object-cover rounded-lg shadow-lg relative z-10">
                        <div class="absolute -left-6 -top-6 w-20 h-20 bg-accent rounded-full flex items-center justify-center text-white font-bold z-20">
                            <div>
                                <div class="text-2xl text-center">10</div>
                                <div class="text-xs text-center">ANS</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Texte du côté droit en desktop, en bas en mobile -->
                    <div class="lg:w-1/2">
                        <h3 class="text-2xl font-semibold text-primary mb-4">Expertise & Savoir-faire depuis 2020</h3>
                        <p class="text-gray-700 mb-6 leading-relaxed">
                            Fondée en 2020 à Pacy-sur-Eure, l'Entreprise Duval s'est forgée une solide réputation grâce à son expertise dans le domaine de la couverture et rénovation. Spécialistes des toitures traditionnelles normandes, nous intervenons sur tous types de bâtiments, qu'il s'agisse de constructions neuves ou anciennes.
                        </p>
                        <p class="text-gray-700 mb-6 leading-relaxed">
                            Notre équipe d'artisans qualifiés met son savoir-faire au service de vos projets, avec une attention particulière portée à la qualité des matériaux et aux finitions. Nous sommes fiers de perpétuer les traditions de l'artisanat tout en intégrant les techniques modernes pour vous garantir des réalisations durables et esthétiques.
                        </p>
                        <p class="text-gray-700 mb-6 leading-relaxed">
                            Que vous ayez besoin d'une rénovation complète de votre villa ou de la restauration d'une longère traditionnelle normande, notre expertise s'adapte à tous types de projets dans les départements de l'Eure (27), l'Orne (61), la Seine-Maritime (76) et le Calvados (14).
                        </p>
                        
                        <!-- Points forts avec icônes -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 bg-primary rounded-full p-2 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-medium text-primary">Qualité garantie</h4>
                                    <p class="text-gray-600">Travaux réalisés dans les règles de l'art</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="flex-shrink-0 bg-primary rounded-full p-2 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-medium text-primary">Délais respectés</h4>
                                    <p class="text-gray-600">Planification rigoureuse de chaque projet</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="flex-shrink-0 bg-primary rounded-full p-2 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-medium text-primary">Artisans qualifiés</h4>
                                    <p class="text-gray-600">Personnel formé et expérimenté</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="flex-shrink-0 bg-primary rounded-full p-2 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-medium text-primary">Satisfaction client</h4>
                                    <p class="text-gray-600">Notre priorité pour chaque chantier</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Bouton CTA -->
                        <div class="mt-10">
                            <a href="#contact" class="inline-block bg-accent hover:bg-accent/90 text-white font-semibold py-3 px-6 rounded-md transition-colors duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1">
                                Demander un devis gratuit
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Statistiques de l'entreprise -->
                <div class="mt-20 bg-gray-50 rounded-xl shadow-md p-8">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                        <div class="p-4">
                            <div class="text-4xl font-bold text-accent mb-2">10+</div>
                            <div class="text-gray-700 font-medium">Années d'expérience</div>
                        </div>
                        <div class="p-4">
                            <div class="text-4xl font-bold text-accent mb-2">350+</div>
                            <div class="text-gray-700 font-medium">Projets réalisés</div>
                        </div>
                        <div class="p-4">
                            <div class="text-4xl font-bold text-accent mb-2">98%</div>
                            <div class="text-gray-700 font-medium">Clients satisfaits</div>
                        </div>
                        <div class="p-4">
                            <div class="text-4xl font-bold text-accent mb-2">4</div>
                            <div class="text-gray-700 font-medium">Départements couverts</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Autres sections seront ajoutées ici -->
        
        <!-- Section Nos Services -->
        <section id="services" class="py-16 bg-gray-50">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre de section -->
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-primary mb-2">Nos services</h2>
                    <div class="flex justify-center items-center gap-2">
                        <div class="h-1 w-12 bg-accent"></div>
                        <span class="text-accent font-medium text-lg">Solutions complètes</span>
                        <div class="h-1 w-12 bg-accent"></div>
                    </div>
                    <p class="mt-4 text-gray-600 max-w-3xl mx-auto">
                        Entreprise Duval est votre partenaire de confiance pour tous vos travaux de toiture, nettoyage, ravalement, peinture et maçonnerie dans les départements 27, 61, 76 et 14. Notre équipe d'artisans expérimentés vous accompagne dans tous vos projets de rénovation et restauration.
                    </p>
                </div>
                
                <!-- Grille de services -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Service 1: Pose de toiture -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-transform hover:scale-105">
                        <div class="relative h-64">
                            <img src="{{ asset('images/photos/photo_pose_toiture.jpg') }}" 
                                 alt="Pose de toiture" 
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-primary bg-opacity-40 flex items-center justify-center">
                                <h3 class="text-2xl font-bold text-white">Pose de toiture</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4 flex items-center justify-center">
                                <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                </div>
                            </div>
                            <p class="text-gray-600 text-center mb-4">
                                Installation professionnelle de tous types de toitures. Nous intervenons pour des constructions neuves ou des rénovations complètes, avec une expertise particulière pour les toitures traditionnelles normandes.
                            </p>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center text-gray-700">
                                    <svg class="w-4 h-4 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Couverture tuiles, ardoises, zinc
                                </li>
                                <li class="flex items-center text-gray-700">
                                    <svg class="w-4 h-4 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Pose de fenêtres de toit
                                </li>
                                <li class="flex items-center text-gray-700">
                                    <svg class="w-4 h-4 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Travaux de charpente
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Service 2: Réparation et nettoyage -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-transform hover:scale-105">
                        <div class="relative h-64">
                            <img src="{{ asset('images/photos/photo_reparation_demoussage.webp') }}" 
                                 alt="Réparation et nettoyage de toiture" 
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-primary bg-opacity-40 flex items-center justify-center">
                                <h3 class="text-2xl font-bold text-white">Réparation & Démoussage</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4 flex items-center justify-center">
                                <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                            </div>
                            <p class="text-gray-600 text-center mb-4">
                                Entretien, réparation et nettoyage professionnel de votre toiture pour prolonger sa durée de vie. Nous intervenons rapidement pour tous types de dommages, fuites ou problèmes d'entretien.
                            </p>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center text-gray-700">
                                    <svg class="w-4 h-4 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Réparation de fuites et infiltrations
                                </li>
                                <li class="flex items-center text-gray-700">
                                    <svg class="w-4 h-4 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Démoussage et traitement hydrofuge
                                </li>
                                <li class="flex items-center text-gray-700">
                                    <svg class="w-4 h-4 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Nettoyage haute pression
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Service 3: Travaux de maçonnerie et ravalement -->
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition-transform hover:scale-105">
                        <div class="relative h-64">
                            <img src="{{ asset('images/photos/photo_ravalament_maconnerie.jpg') }}" 
                                 alt="Travaux de maçonnerie et ravalement" 
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-primary bg-opacity-40 flex items-center justify-center">
                                <h3 class="text-2xl font-bold text-white">Ravalement & Maçonnerie</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4 flex items-center justify-center">
                                <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                            </div>
                            <p class="text-gray-600 text-center mb-4">
                                Travaux de ravalement de façade, peinture extérieure et maçonnerie générale. Nous redonnons éclat et protection à votre habitation avec des finitions soignées et durables.
                            </p>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center text-gray-700">
                                    <svg class="w-4 h-4 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Ravalement de façade tous supports
                                </li>
                                <li class="flex items-center text-gray-700">
                                    <svg class="w-4 h-4 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Peinture extérieure
                                </li>
                                <li class="flex items-center text-gray-700">
                                    <svg class="w-4 h-4 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Travaux de maçonnerie générale
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Caractéristiques supplémentaires -->
                <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-primary">
                        <div class="text-center mb-4">
                            <div class="inline-block p-3 rounded-full bg-primary/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <h3 class="mt-2 text-xl font-semibold text-primary">Garantie Décennale</h3>
                        </div>
                        <p class="text-gray-600 text-center">
                            Tous nos travaux de toiture et de rénovation sont couverts par une garantie décennale pour votre tranquillité d'esprit.
                        </p>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-primary">
                        <div class="text-center mb-4">
                            <div class="inline-block p-3 rounded-full bg-primary/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <h3 class="mt-2 text-xl font-semibold text-primary">Devis Gratuit</h3>
                        </div>
                        <p class="text-gray-600 text-center">
                            Nous proposons des devis détaillés et gratuits avant tout démarrage de chantier, sans engagement de votre part.
                        </p>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow-md border-t-4 border-primary">
                        <div class="text-center mb-4">
                            <div class="inline-block p-3 rounded-full bg-primary/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <h3 class="mt-2 text-xl font-semibold text-primary">Intervention Rapide</h3>
                        </div>
                        <p class="text-gray-600 text-center">
                            Notre équipe intervient rapidement, notamment pour les urgences liées à des fuites ou dégâts importants sur votre toiture.
                        </p>
                    </div>
                </div>
                
                <!-- CTA -->
                <div class="mt-16 text-center">
                    <a href="#contact" class="inline-block bg-primary hover:bg-primary/90 text-white font-semibold py-3 px-8 rounded-md transition-colors duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1">
                        Demander votre devis personnalisé
                    </a>
                    <p class="mt-4 text-gray-600">Sans engagement et réponse sous 48h</p>
                </div>
            </div>
        </section>
        
        <!-- Section Nos Chantiers -->
        <section id="projects" class="py-16 bg-white">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre de section -->
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-primary mb-2">Nos chantiers</h2>
                    <div class="flex justify-center items-center gap-2">
                        <div class="h-1 w-12 bg-accent"></div>
                        <span class="text-accent font-medium text-lg">Réalisations récentes</span>
                        <div class="h-1 w-12 bg-accent"></div>
                    </div>
                    <p class="mt-4 text-gray-600 max-w-3xl mx-auto">
                        Découvrez nos dernières réalisations à travers la Normandie et l'Île-de-France. Chaque projet témoigne de notre savoir-faire et de notre engagement envers la qualité.
                    </p>
                </div>
                
                <!-- Filtres de projets -->
                <div class="flex flex-wrap justify-center gap-3 mb-10">
                    <button class="px-5 py-2 bg-primary text-white rounded-full hover:bg-opacity-90 transition filter-btn active" data-filter="all">Tous</button>
                    <button class="px-5 py-2 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300 transition filter-btn" data-filter="toiture">Toitures</button>
                    <button class="px-5 py-2 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300 transition filter-btn" data-filter="renovation">Rénovation</button>
                    <button class="px-5 py-2 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300 transition filter-btn" data-filter="facade">Façades</button>
                </div>
                
                <!-- Grille de projets -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="projects-grid">
                    <!-- Projet 1 -->
                    <div class="group project-item" data-category="toiture renovation">
                        <div class="relative overflow-hidden rounded-lg shadow-lg">
                            <img src="{{ asset('images/photos/toiture_ardoise.png') }}" 
                                 alt="Rénovation toiture ardoise - Pacy-sur-Eure" 
                                 class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/80 to-transparent text-white">
                                <div class="inline-block px-3 py-1 bg-accent text-white text-xs font-semibold rounded-full mb-2">
                                    Toiture
                                </div>
                                <h3 class="text-xl font-semibold">Rénovation toiture ardoise</h3>
                                <p class="text-sm opacity-90">Pacy-sur-Eure (27)</p>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="text-gray-600">
                                Rénovation complète d'une toiture en ardoise sur une maison de caractère, avec remplacement des gouttières en zinc.
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Ardoise naturelle</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Gouttières zinc</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Rénovation</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Projet 2 -->
                    <div class="group project-item" data-category="toiture">
                        <div class="relative overflow-hidden rounded-lg shadow-lg">
                            <img src="{{ asset('images/photos/toiture_tuiles.png') }}" 
                                 alt="Pose de toiture neuve - Évreux" 
                                 class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/80 to-transparent text-white">
                                <div class="inline-block px-3 py-1 bg-accent text-white text-xs font-semibold rounded-full mb-2">
                                    Toiture
                                </div>
                                <h3 class="text-xl font-semibold">Pose de toiture neuve</h3>
                                <p class="text-sm opacity-90">Évreux (27)</p>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="text-gray-600">
                                Installation d'une nouvelle toiture en tuiles pour une construction résidentielle récente, avec pose de fenêtres de toit.
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Tuiles terre cuite</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Construction neuve</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Fenêtres de toit</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Projet 3 -->
                    <div class="group project-item" data-category="facade">
                        <div class="relative overflow-hidden rounded-lg shadow-lg">
                            <img src="{{ asset('images/photos/ravalement_facades.png') }}" 
                                 alt="Ravalement de façade - Vernon" 
                                 class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/80 to-transparent text-white">
                                <div class="inline-block px-3 py-1 bg-accent text-white text-xs font-semibold rounded-full mb-2">
                                    Façade
                                </div>
                                <h3 class="text-xl font-semibold">Ravalement de façade</h3>
                                <p class="text-sm opacity-90">Vernon (27)</p>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="text-gray-600">
                                Ravalement complet d'une façade ancienne avec application d'un enduit à la chaux et rénovation des encadrements.
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Enduit à la chaux</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Rénovation</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Bâtiment ancien</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Projet 4 -->
                    <div class="group project-item" data-category="toiture entretien">
                        <div class="relative overflow-hidden rounded-lg shadow-lg">
                            <img src="{{ asset('images/photos/photo_reparation_demoussage.webp') }}" 
                                 alt="Démoussage toiture - Lisieux" 
                                 class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/80 to-transparent text-white">
                                <div class="inline-block px-3 py-1 bg-accent text-white text-xs font-semibold rounded-full mb-2">
                                    Entretien
                                </div>
                                <h3 class="text-xl font-semibold">Démoussage de toiture</h3>
                                <p class="text-sm opacity-90">Lisieux (14)</p>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="text-gray-600">
                                Nettoyage et démoussage d'une toiture de pavillon résidentiel avec traitement hydrofuge pour une protection durable.
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Démoussage</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Traitement hydrofuge</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Entretien</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Projet 5 -->
                    <div class="group project-item" data-category="renovation facade toiture">
                        <div class="relative overflow-hidden rounded-lg shadow-lg">
                            <img src="{{ asset('images/photos/photo_renovation_complete.png') }}" 
                                 alt="Rénovation façade et toiture - Rouen" 
                                 class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/80 to-transparent text-white">
                                <div class="inline-block px-3 py-1 bg-accent text-white text-xs font-semibold rounded-full mb-2">
                                    Rénovation
                                </div>
                                <h3 class="text-xl font-semibold">Rénovation complète</h3>
                                <p class="text-sm opacity-90">Rouen (76)</p>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="text-gray-600">
                                Rénovation complète d'une maison de ville avec réfection de la toiture et ravalement de façade avec isolation thermique extérieure.
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">ITE</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Rénovation globale</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Économies d'énergie</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Projet 6 -->
                    <div class="group project-item" data-category="renovation toiture">
                        <div class="relative overflow-hidden rounded-lg shadow-lg">
                            <img src="{{ asset('images/photos/photo_restauration_longere.png') }}" 
                                 alt="Restauration longère normande - Argentan" 
                                 class="w-full h-64 object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/80 to-transparent text-white">
                                <div class="inline-block px-3 py-1 bg-accent text-white text-xs font-semibold rounded-full mb-2">
                                    Restauration
                                </div>
                                <h3 class="text-xl font-semibold">Restauration longère</h3>
                                <p class="text-sm opacity-90">Argentan (61)</p>
                            </div>
                        </div>
                        <div class="p-4">
                            <p class="text-gray-600">
                                Restauration d'une longère normande traditionnelle avec remplacement de la toiture en chaume et rénovation des murs à colombages.
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Chaume</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Colombages</span>
                                <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">Patrimoine</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination / Bouton Voir plus -->
                <div class="mt-12 text-center">
                    <!-- Bouton supprimé -->
                </div>
            </div>
        </section>
        
        <!-- Section Nos Spécialités -->
        <section id="specialties" class="py-16 bg-gray-50">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre de section -->
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-primary mb-2">Nos spécialités</h2>
                    <div class="flex justify-center items-center gap-2">
                        <div class="h-1 w-12 bg-accent"></div>
                        <span class="text-accent font-medium text-lg">Savoir-faire & Expertise</span>
                        <div class="h-1 w-12 bg-accent"></div>
                    </div>
                    <p class="mt-4 text-gray-600 max-w-3xl mx-auto">
                        Découvrez les domaines d'expertise de l'Entreprise Duval, fruit de 10 années d'expérience et de perfectionnement dans les métiers de la couverture et de la rénovation. Notre équipe maîtrise les techniques traditionnelles et modernes pour réaliser vos projets de rénovation complète de villa et restauration de longère.
                    </p>
                </div>
                
                <!-- Nouvelle grille de spécialités -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Spécialité 1 -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-md transform transition-transform hover:scale-105">
                        <div class="h-64 overflow-hidden">
                            <img src="{{ asset('images/photos/photo_toiture_traditionnelle.jpg') }}" alt="Toitures traditionnelles en Normandie" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-primary/30 flex items-center justify-center">
                                <h3 class="text-2xl font-bold text-white">Toitures Traditionnelles</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-600 text-center">
                                Pose et rénovation de toitures en ardoise, tuile ou zinc selon les techniques traditionnelles normandes. Respect du patrimoine architectural local et utilisation de matériaux de haute qualité pour des résultats durables et esthétiques.
                            </p>
                            <div class="mt-4 flex flex-wrap justify-center gap-2">
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Ardoise</span>
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Tuile</span>
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Zinc</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Spécialité 3 (anciennement Spécialité 3) -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-md transform transition-transform hover:scale-105">
                        <div class="h-64 overflow-hidden">
                            <img src="{{ asset('images/photos/photo_ravalament_maconnerie.jpg') }}" alt="Ravalement et façades en Normandie" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-primary/30 flex items-center justify-center">
                                <h3 class="text-2xl font-bold text-white">Façades & Maçonnerie</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-600 text-center">
                                Ravalement de façades, enduits décoratifs et travaux de maçonnerie générale. Redonnez vie et protection à l'enveloppe de votre maison avec nos techniques éprouvées et notre savoir-faire artisanal pour des finitions impeccables.
                            </p>
                            <div class="mt-4 flex flex-wrap justify-center gap-2">
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Enduits</span>
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Peinture</span>
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Réparation</span>
                            </div>
                        </div>
                    </div>
                </div>
          
                <!-- Ajout des spécialités supplémentaires -->
                <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Rénovation complète -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-md transform transition-transform hover:scale-105">
                        <div class="h-64 overflow-hidden">
                            <img src="{{ asset('images/photos/photo_renovation_complete.png') }}" alt="Rénovation complète de villa en Normandie" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-primary/30 flex items-center justify-center">
                                <h3 class="text-2xl font-bold text-white">Rénovation Complète</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-600 text-center">
                                Transformation totale de votre villa ou maison avec une prise en charge globale du projet. De la toiture aux finitions intérieures, nous coordonnons l'ensemble des travaux pour un résultat harmonieux et à la hauteur de vos attentes.
                            </p>
                            <div class="mt-4 flex flex-wrap justify-center gap-2">
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Villa</span>
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Maison</span>
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Projet global</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Restauration longère -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-md transform transition-transform hover:scale-105">
                        <div class="h-64 overflow-hidden">
                            <img src="{{ asset('images/photos/photo_restauration_longere.png') }}" alt="Restauration de longère normande traditionnelle" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-primary/30 flex items-center justify-center">
                                <h3 class="text-2xl font-bold text-white">Restauration Longère</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-gray-600 text-center">
                                Restauration minutieuse de longères traditionnelles normandes dans le respect des techniques ancestrales. Notre expertise permet de préserver le charme et l'authenticité de ces habitations tout en les adaptant aux standards de confort actuels.
                            </p>
                            <div class="mt-4 flex flex-wrap justify-center gap-2">
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Colombages</span>
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Chaume</span>
                                <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-sm rounded-full">Patrimoine</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Logos de certifications sans titre -->
                <div class="mt-16 bg-white rounded-xl p-8 shadow-md">
                    <div class="flex flex-wrap justify-center items-center gap-12">
                        <div class="flex flex-col items-center">
                            <div class="w-28 h-28 rounded-full flex items-center justify-center">
                                <img src="{{ asset('images/photos/logo_qualibat.webp') }}" alt="Logo Qualibat RGE" class="w-full h-auto">
                            </div>
                        </div>
                        
                        <div class="flex flex-col items-center">
                            <div class="w-24 h-24 flex items-center justify-center">
                                <img src="{{ asset('images/photos/logo_garantiedecennale.webp') }}" alt="Garantie Décennale" class="w-full h-auto">
                            </div>
                            <p class="mt-2 font-medium text-primary">Garantie Décennale</p>
                        </div>
                    </div>
                </div>
                
                <!-- Zones d'intervention -->
                <div class="mt-16 bg-white rounded-xl shadow-md p-8">
                    <h3 class="text-2xl font-semibold text-primary text-center mb-8">Nos Zones d'Intervention</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="bg-gray-50 p-5 rounded-lg text-center">
                            <div class="inline-block bg-primary text-white text-2xl font-bold rounded-full w-12 h-12 flex items-center justify-center mb-3">
                                27
                            </div>
                            <h4 class="text-xl font-semibold text-primary mb-2">Eure</h4>
                            <p class="text-gray-600">Couvreur & Rénovation à Évreux, Pacy-sur-Eure, Vernon, Les Andelys et environs</p>
                        </div>
                        
                        <div class="bg-gray-50 p-5 rounded-lg text-center">
                            <div class="inline-block bg-primary text-white text-2xl font-bold rounded-full w-12 h-12 flex items-center justify-center mb-3">
                                61
                            </div>
                            <h4 class="text-xl font-semibold text-primary mb-2">Orne</h4>
                            <p class="text-gray-600">Couvreur & Rénovation à Alençon, Argentan, Flers, L'Aigle et environs</p>
                        </div>
                        
                        <div class="bg-gray-50 p-5 rounded-lg text-center">
                            <div class="inline-block bg-primary text-white text-2xl font-bold rounded-full w-12 h-12 flex items-center justify-center mb-3">
                                76
                            </div>
                            <h4 class="text-xl font-semibold text-primary mb-2">Seine-Maritime</h4>
                            <p class="text-gray-600">Couvreur & Rénovation à Rouen, Le Havre, Dieppe, Yvetot et environs</p>
                        </div>
                        
                        <div class="bg-gray-50 p-5 rounded-lg text-center">
                            <div class="inline-block bg-primary text-white text-2xl font-bold rounded-full w-12 h-12 flex items-center justify-center mb-3">
                                14
                            </div>
                            <h4 class="text-xl font-semibold text-primary mb-2">Calvados</h4>
                            <p class="text-gray-600">Couvreur & Rénovation à Caen, Lisieux, Bayeux, Deauville et environs</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Section Avis -->
        <section id="reviews" class="py-16 bg-white">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre de section -->
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-primary mb-2">Avis clients</h2>
                    <div class="flex justify-center items-center gap-2">
                        <div class="h-1 w-12 bg-accent"></div>
                        <span class="text-accent font-medium text-lg">Ce que nos clients disent</span>
                        <div class="h-1 w-12 bg-accent"></div>
                    </div>
                    <p class="mt-4 text-gray-600 max-w-3xl mx-auto">
                        Découvrez les témoignages de nos clients satisfaits. Votre confiance est notre plus grande récompense.
                    </p>
                </div>
                
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Formulaire d'ajout d'avis -->
                    <div class="lg:w-1/3 bg-gray-50 p-6 rounded-xl shadow-md">
                        <h3 class="text-xl font-semibold text-primary mb-4">Partagez votre expérience</h3>
                        <form id="reviewForm" class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Votre prénom</label>
                                <input type="text" id="name" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Note</label>
                                <div class="flex space-x-2" id="ratingStars">
                                    <button type="button" class="text-2xl text-gray-300 hover:text-yellow-400 focus:outline-none" data-rating="1">★</button>
                                    <button type="button" class="text-2xl text-gray-300 hover:text-yellow-400 focus:outline-none" data-rating="2">★</button>
                                    <button type="button" class="text-2xl text-gray-300 hover:text-yellow-400 focus:outline-none" data-rating="3">★</button>
                                    <button type="button" class="text-2xl text-gray-300 hover:text-yellow-400 focus:outline-none" data-rating="4">★</button>
                                    <button type="button" class="text-2xl text-gray-300 hover:text-yellow-400 focus:outline-none" data-rating="5">★</button>
                                </div>
                                <input type="hidden" id="rating" name="rating" value="0" required>
                            </div>
                            
                            <div>
                                <label for="comment" class="block text-sm font-medium text-gray-700 mb-1">Votre commentaire</label>
                                <textarea id="comment" name="comment" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" required></textarea>
                            </div>
                            
                            <button type="submit" class="w-full py-2 px-4 bg-accent hover:bg-accent/90 text-white font-semibold rounded-md transition duration-300 shadow-md">
                                Envoyer mon avis
                            </button>
                            
                            <p class="text-xs text-gray-500 text-center mt-2">
                                Vous pouvez également laisser un avis sur <a href="https://g.page/r/xyz123" target="_blank" class="text-primary hover:underline">notre page Google</a>
                            </p>
                        </form>
                    </div>
                    
                    <!-- Affichage des avis -->
                    <div class="lg:w-2/3" id="reviewsContainer">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-semibold text-primary">Avis récents</h3>
                            <div class="flex items-center">
                                <div class="text-yellow-400 text-xl font-bold mr-2">4.8</div>
                                <div class="flex text-yellow-400">
                                    <span>★★★★★</span>
                                </div>
                                <span class="ml-2 text-gray-600 text-sm">({{ count($reviews) }} avis)</span>
                            </div>
                        </div>
                        
                        <!-- Google Reviews -->
                        <div class="mb-6">
                            <a href="https://g.page/r/xyz123" target="_blank" class="flex items-center mb-4 text-primary hover:underline">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="mr-2">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                    <path fill="none" d="M1 1h22v22H1z"/>
                                </svg>
                                Voir tous nos avis sur Google
                            </a>
                        
                            <div class="grid gap-4" id="reviewsList">
                                <!-- Conteneur pour les nouveaux avis -->
                                <div id="newReviews"></div>
                                
                                @foreach($reviews as $review)
                                <!-- Avis client dynamique -->
                                <div class="bg-white p-5 rounded-xl shadow-sm review-item">
                                    <div class="flex justify-between mb-2">
                                        <div class="font-semibold">{{ $review->name }}</div>
                                        <div class="text-yellow-400">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    ★
                                                @else
                                                    <span class="text-gray-300">★</span>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="text-gray-600 text-sm">
                                        "{{ $review->comment }}"
                                    </p>
                                    <div class="text-gray-400 text-xs mt-2">
                                        {{ $review->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <!-- Bouton Voir plus -->
                            @if(count($reviews) > 3)
                            <div class="text-center mt-6">
                                <button id="showMoreReviews" class="inline-block px-6 py-2 bg-primary text-white rounded-md hover:bg-primary-dark transition-colors">
                                    Voir plus d'avis
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Section Galerie -->
        <section id="gallery" class="py-16 bg-gray-50">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre de section -->
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-primary mb-2">Galerie photos</h2>
                    <div class="flex justify-center items-center gap-2">
                        <div class="h-1 w-12 bg-accent"></div>
                        <span class="text-accent font-medium text-lg">Nos réalisations en images</span>
                        <div class="h-1 w-12 bg-accent"></div>
                    </div>
                </div>
                
                <!-- Grille de photos -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <div class="relative group overflow-hidden rounded-lg">
                        <img src="{{ asset('images/photos/toiture_ardoise.png') }}" alt="Photo toiture ardoise" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Toiture ardoise</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg">
                        <img src="{{ asset('images/photos/toiture_tuiles.png') }}" alt="Photo toiture tuile" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Toiture tuile</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg">
                        <img src="{{ asset('images/photos/ravalement_facades.png') }}" alt="Photo ravalement façade" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Ravalement façade</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg">
                        <img src="{{ asset('images/photos/isolation_toiture.jpeg') }}" alt="Photo isolation toiture" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Isolation toiture</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg md:col-span-2">
                        <img src="{{ asset('images/photos/charpente_traditionnelle.jpeg') }}" alt="Photo charpente traditionnelle" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Charpente traditionnelle</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg">
                        <img src="{{ asset('images/photos/maconnerie.png') }}" alt="Photo maçonnerie" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Maçonnerie</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg">
                        <img src="{{ asset('images/photos/zinc_toiture.jpeg') }}" alt="Photo zinc toiture" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Zinc toiture</span>
                        </div>
                    </div>
                    
                    <!-- Nouvelles photos ajoutées -->
                    <div class="relative group overflow-hidden rounded-lg">
                        <img src="{{ asset('images/photos/photo_renovation_complete.png') }}" alt="Rénovation complète de villa" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Rénovation complète</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg">
                        <img src="{{ asset('images/photos/photo_restauration_longere.png') }}" alt="Restauration de longère normande" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Restauration longère</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg md:col-span-2">
                        <img src="{{ asset('images/photos/photo_reparation_demoussage.webp') }}" alt="Démoussage et nettoyage de toiture" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Démoussage toiture</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg">
                        <img src="{{ asset('images/photos/photo_toiture_traditionnelle.jpg') }}" alt="Toiture traditionnelle normande" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Toiture traditionnelle</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg">
                        <img src="{{ asset('images/photos/photo_ravalament_maconnerie.jpg') }}" alt="Ravalement et maçonnerie" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Ravalement et maçonnerie</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg">
                        <img src="{{ asset('images/photos/photo_accueil.webp') }}" alt="Artisans couvreurs au travail" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Équipe d'artisans</span>
                        </div>
                    </div>
                    
                    <div class="relative group overflow-hidden rounded-lg md:col-span-2">
                        <img src="{{ asset('images/photos/photo_pose_toiture.jpg') }}" alt="Pose de toiture neuve" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <span class="text-white font-semibold">Pose de toiture</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Section Contact -->
        <section id="contact" class="py-16 bg-primary text-white">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Titre de section -->
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Contactez-nous</h2>
                    <div class="flex justify-center items-center gap-2">
                        <div class="h-1 w-12 bg-accent"></div>
                        <span class="text-accent font-medium text-lg">Demandez un devis gratuit</span>
                        <div class="h-1 w-12 bg-accent"></div>
                    </div>
                    <p class="mt-4 text-gray-200 max-w-3xl mx-auto">
                        Vous avez un projet de toiture, rénovation ou ravalement ? N'hésitez pas à nous contacter pour obtenir un devis personnalisé et gratuit.
                    </p>
                </div>
                
                <div class="flex flex-col lg:flex-row gap-10">
                    <!-- Informations de contact -->
                    <div class="lg:w-1/3 bg-white text-gray-800 rounded-xl p-8 shadow-lg">
                        <h3 class="text-2xl font-semibold text-primary mb-6">Nos coordonnées</h3>
                        
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 bg-primary/10 p-3 rounded-full mr-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-medium text-primary mb-1">Téléphone</h4>
                                    <a href="tel:+33780229671" class="text-gray-600 hover:text-primary transition">07 80 22 96 71</a>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="flex-shrink-0 bg-primary/10 p-3 rounded-full mr-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-medium text-primary mb-1">Email</h4>
                                    <a href="mailto:duvalthierry860@gmail.com" class="text-gray-600 hover:text-primary transition">duvalthierry860@gmail.com</a>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="flex-shrink-0 bg-primary/10 p-3 rounded-full mr-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-medium text-primary mb-1">Adresse</h4>
                                    <p class="text-gray-600"><br>27120 Pacy-sur-Eure</p>
                                </div>
                            </div>
                        </div>
                        
                       
                    </div>
                    
                    <!-- Formulaire de contact -->
                    <div class="lg:w-2/3">
                        <!-- Messages de succès/erreur -->
                        <div id="contactSuccess" class="hidden mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.
                        </div>
                        <div id="contactError" class="hidden mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            Une erreur est survenue lors de l'envoi de votre message. Veuillez réessayer.
                        </div>

                        <form id="contactForm" class="bg-white rounded-xl p-8 shadow-lg">
                            <h3 class="text-2xl font-semibold text-primary mb-6">Formulaire de contact</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="firstname" class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                                    <input type="text" id="firstname" name="firstname" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-black" required>
                                </div>
                                
                                <div>
                                    <label for="lastname" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                                    <input type="text" id="lastname" name="lastname" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-black" required>
                                </div>
                                
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" id="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-black" required>
                                </div>
                                
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                    <input type="tel" id="phone" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-black" required>
                                </div>
                                
                                <div class="md:col-span-2">
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                                    <input type="text" id="address" name="address" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-black">
                                </div>
                                
                                <div>
                                    <label for="city" class="block text-sm font-medium text-gray-700 mb-1">Ville</label>
                                    <input type="text" id="city" name="city" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-black">
                                </div>
                                
                                <div>
                                    <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-1">Code postal</label>
                                    <input type="text" id="postal_code" name="postal_code" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-black">
                                </div>
                                
                                <div class="md:col-span-2">
                                    <label for="service" class="block text-sm font-medium text-gray-700 mb-1">Service demandé</label>
                                    <select id="service" name="service" class="w-full px-4 py-2 border border-gray-300 text-black rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                        <option value="">Sélectionnez un service</option>
                                        <option value="toiture">Pose de toiture</option>
                                        <option value="reparation">Réparation de toiture</option>
                                        <option value="nettoyage">Nettoyage et démoussage</option>
                                        <option value="ravalement">Ravalement de façade</option>
                                        <option value="isolation">Isolation toiture</option>
                                        <option value="autre">Autre (précisez)</option>
                                    </select>
                                </div>
                                
                                <div class="md:col-span-2">
                                    <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Votre message</label>
                                    <textarea id="message" name="message" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-black" required></textarea>
                                </div>
                                
                                <div class="md:col-span-2">
                                    <div class="flex items-start">
                                        <div class="flex items-center h-5">
                                            <input id="privacy" name="privacy" type="checkbox" class="focus:ring-primary h-4 w-4 text-primary border-gray-300 rounded" required>
                                        </div>
                                        <div class="ml-3 text-sm">
                                            <label for="privacy" class="text-gray-700">J'accepte que mes données soient traitées dans le cadre de ma demande de contact</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="inline-block bg-accent hover:bg-accent/90 text-white font-semibold py-3 px-8 rounded-md transition-colors duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-1">
                                    Envoyer ma demande
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Carte Google Maps -->
                <div class="mt-16 bg-white rounded-xl overflow-hidden shadow-lg">
                    <div class="h-96 w-full">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d20803.483113210654!2d1.3632781!3d49.01724155!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e1296a535f4131%3A0x40c14484fb1fb50!2s27120%20Pacy-sur-Eure!5e0!3m2!1sfr!2sfr!4v1625584867349!5m2!1sfr!2sfr" 
                                width="100%" 
                                height="100%" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Footer -->
        <footer class="bg-gray-900 text-white pt-16 pb-8">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                    <!-- Informations entreprise -->
                    <div>
                        <h3 class="text-xl font-bold mb-4">Entreprise Duval</h3>
                        <p class="text-gray-400 mb-4">Artisan couvreur & rénovation à Pacy-sur-Eure. Spécialiste de la rénovation complète de villa et restauration de longère, intervenant dans toute la Normandie et l'Île-de-France depuis 10 ans.</p>
                       
                    </div>
                    
                    <!-- Navigation -->
                    <div>
                        <h3 class="text-xl font-bold mb-4">Navigation</h3>
                        <ul class="space-y-2">
                            <li><a href="#about" class="text-gray-400 hover:text-white transition">À propos</a></li>
                            <li><a href="#services" class="text-gray-400 hover:text-white transition">Nos services</a></li>
                            <li><a href="#projects" class="text-gray-400 hover:text-white transition">Nos chantiers</a></li>
                            <li><a href="#specialties" class="text-gray-400 hover:text-white transition">Nos spécialités</a></li>
                            <li><a href="#reviews" class="text-gray-400 hover:text-white transition">Avis clients</a></li>
                            <li><a href="#contact" class="text-gray-400 hover:text-white transition">Contact</a></li>
                        </ul>
                    </div>
                    
                    <!-- Services -->
                    <div>
                        <h3 class="text-xl font-bold mb-4">Nos services</h3>
                        <ul class="space-y-2">
                            <li><a href="#services" class="text-gray-400 hover:text-white transition">Pose de toiture</a></li>
                            <li><a href="#services" class="text-gray-400 hover:text-white transition">Réparation & démoussage</a></li>
                            <li><a href="#services" class="text-gray-400 hover:text-white transition">Ravalement & maçonnerie</a></li>
                            <li><a href="#services" class="text-gray-400 hover:text-white transition">Isolation toiture</a></li>
                            <li><a href="#services" class="text-gray-400 hover:text-white transition">Zinguerie</a></li>
                        </ul>
                    </div>
                    
                    <!-- Contact -->
                    <div>
                        <h3 class="text-xl font-bold mb-4">Contact</h3>
                        <div class="space-y-3">
                            <p class="flex items-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <a href="tel:+33780229671" class="hover:text-white transition">07 80 22 96 71</a>
                            </p>
                            <p class="flex items-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <a href="mailto:duvalthierry860@gmail.com" class="hover:text-white transition">duvalthierry860@gmail.com</a>
                            </p>
                            <p class="flex items-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Contact 7j/7</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-12 pt-8 border-t border-gray-800 text-center text-gray-400">
                    <p>&copy; {{ date('Y') }} Entreprise Duval - Tous droits réservés | <a href="#" class="hover:text-white transition">Mentions légales</a></p>
                    <p class="mt-2">Réalisé par <a href="https://elmdigitalagency.fr" target="_blank" class="text-accent hover:text-white transition">ELM DIGITAL AGENCY</a></p>
                </div>
            </div>
        </footer>
    </main>
    
    <!-- JavaScript pour les filtres de projets -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Récupérer les éléments
            const filterButtons = document.querySelectorAll('.filter-btn');
            const projectItems = document.querySelectorAll('.project-item');
            
            // Ajouter les événements de clic sur les boutons de filtre
            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Supprimer la classe active de tous les boutons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    filterButtons.forEach(btn => {
                        btn.classList.remove('bg-primary', 'text-white');
                        btn.classList.add('bg-gray-200', 'text-gray-700');
                    });
                    
                    // Ajouter la classe active au bouton cliqué
                    button.classList.add('active');
                    button.classList.remove('bg-gray-200', 'text-gray-700');
                    button.classList.add('bg-primary', 'text-white');
                    
                    // Obtenir la valeur du filtre
                    const filterValue = button.getAttribute('data-filter');
                    
                    // Filtrer les projets
                    projectItems.forEach(item => {
                        // Récupérer les catégories de l'élément
                        const categories = item.getAttribute('data-category').split(' ');
                        
                        // Vérifier si l'élément correspond au filtre
                        if (filterValue === 'all' || categories.includes(filterValue)) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
    
    <!-- JavaScript pour le formulaire d'avis -->
    <script>
        // Définir l'URL de base pour les requêtes API
        const baseUrl = '{{ url("/api/reviews") }}';
        
        document.addEventListener('DOMContentLoaded', function() {
            // Système d'étoiles
            const stars = document.querySelectorAll('#ratingStars button');
            const ratingInput = document.getElementById('rating');
            
            stars.forEach(star => {
                star.addEventListener('click', () => {
                    const rating = parseInt(star.getAttribute('data-rating'));
                    ratingInput.value = rating;
                    
                    // Mise à jour visuelle des étoiles
                    stars.forEach((s, index) => {
                        if (index < rating) {
                            s.classList.add('text-yellow-400');
                            s.classList.remove('text-gray-300');
                        } else {
                            s.classList.remove('text-yellow-400');
                            s.classList.add('text-gray-300');
                        }
                    });
                });
            });
            
            // Gestion des avis - Limiter l'affichage à 3 avis
            const reviewItems = document.querySelectorAll('.review-item');
            const showMoreBtn = document.getElementById('showMoreReviews');
            
            // Cacher les avis au-delà de 3
            let visibleCount = 3;
            let totalReviews = reviewItems.length;
            
            if (totalReviews > visibleCount) {
                for (let i = visibleCount; i < totalReviews; i++) {
                    reviewItems[i].style.display = 'none';
                }
            } else {
                if (showMoreBtn) {
                    showMoreBtn.style.display = 'none';
                }
            }
            
            // Fonction pour afficher plus d'avis
            if (showMoreBtn) {
                showMoreBtn.addEventListener('click', function() {
                    fetch(baseUrl)
                        .then(response => response.json())
                        .then(data => {
                            // Afficher tous les avis existants
                            const existingReviews = document.querySelectorAll('.review-item');
                            existingReviews.forEach(review => {
                                review.style.display = 'block';
                            });
                            
                            showMoreBtn.style.display = 'none';
                        })
                        .catch(error => {
                            console.error('Erreur lors de la récupération des avis:', error);
                        });
                });
            }
            
            // Soumission du formulaire
            const reviewForm = document.getElementById('reviewForm');
            if (reviewForm) {
                reviewForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const name = document.getElementById('name').value;
                    const rating = parseInt(document.getElementById('rating').value);
                    const comment = document.getElementById('comment').value;
                    
                    if (name && rating > 0 && comment) {
                        // Envoi des données au serveur via AJAX
                        fetch(baseUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                name: name,
                                rating: rating,
                                comment: comment
                            })
                        })
                        .then(response => {
                            if (response.ok) {
                                return response.json();
                            }
                            throw new Error('Erreur lors de l\'enregistrement de l\'avis');
                        })
                        .then(review => {
                            // Recharger la page pour afficher le nouvel avis
                            window.location.reload();
                        })
                        .catch(error => {
                            console.error('Erreur:', error);
                            alert('Une erreur est survenue lors de l\'enregistrement de votre avis. Veuillez réessayer.');
                        });
                    } else {
                        alert('Veuillez remplir tous les champs et attribuer une note.');
                    }
                });
            }
        });
    </script>

    <!-- JavaScript pour le formulaire de contact -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const contactForm = document.getElementById('contactForm');
        const successMessage = document.getElementById('contactSuccess');
        const errorMessage = document.getElementById('contactError');

        // Utilisation de l'URL générée par Laravel
        const contactUrl = '{{ url("/api/contact") }}';

        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // Récupération des données du formulaire
                const formData = new FormData(contactForm);
                const data = {
                    firstname: formData.get('firstname'),
                    lastname: formData.get('lastname'),
                    email: formData.get('email'),
                    phone: formData.get('phone'),
                    address: formData.get('address'),
                    city: formData.get('city'),
                    postal_code: formData.get('postal_code'),
                    service: formData.get('service'),
                    message: formData.get('message'), // Bien nommé 'message'
                    recipients: ['duvalthierry860@gmail.com', 'noreply@duval-entreprise.fr']
                };

                console.log('Données envoyées:', data); // Afficher les données pour debug

                // Envoi des données au serveur
                fetch(contactUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(data)
                })
                .then(response => {
                    if (response.ok) {
                        // Afficher le message de succès
                        successMessage.classList.remove('hidden');
                        errorMessage.classList.add('hidden');
                        contactForm.reset();
                        
                        // Masquer le message après 5 secondes
                        setTimeout(() => {
                            successMessage.classList.add('hidden');
                        }, 5000);
                    } else {
                        return response.json().then(data => { throw new Error(data.error || 'Erreur lors de l\'envoi du message'); });
                    }
                })
                .catch(error => {
                    // Afficher le message d'erreur
                    errorMessage.classList.remove('hidden');
                    successMessage.classList.add('hidden');
                    errorMessage.textContent = 'Erreur : ' + error.message;
                    // Masquer le message après 5 secondes
                    setTimeout(() => {
                        errorMessage.classList.add('hidden');
                    }, 5000);
                    
                    console.error('Erreur:', error);
                });
            });
        }
    });
    </script>
</body>
</html>

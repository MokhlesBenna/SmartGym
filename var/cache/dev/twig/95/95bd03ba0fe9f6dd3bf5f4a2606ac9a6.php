<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* base.html.twig */
class __TwigTemplate_8818c3e256dc2c11380cf03730374a33 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 2
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"utf-8\">
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">

    <link rel=\"icon\" href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/favicon.ico"), "html", null, true);
        yield "\">

    <!-- Fonts & Icons -->
    <link href=\"https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700;900&display=swap\" rel=\"stylesheet\">
    <link href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css\" rel=\"stylesheet\">
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css\" rel=\"stylesheet\">

    <!-- Libraries -->
    <link href=\"";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("lib/animate/animate.min.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <link href=\"";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("lib/owlcarousel/assets/owl.carousel.min.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <link href=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">

    <!-- Bootstrap & Main CSS -->
    <link href=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/bootstrap.min.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <link href=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/style.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">

    <style>
        /* Layout for sticky footer */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main.content {
            flex: 1 0 auto;
            padding: 1rem 2rem;
        }


        footer .container > .row > div h5 {
            font-size: 1.1rem;
            margin-bottom: 0.75rem;
        }

        footer .btn-link {
            padding: 0;
            margin-right: 0.3rem;
            font-size: 0.9rem;
        }

        footer p, footer a {
            margin-bottom: 0.25rem;
            color: #ccc;
        }

        /* Profile dropdown styles */
        .nav-profile img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }
        .nav-profile .dropdown-toggle::after {
            margin-left: 0.25rem;
        }
        
    </style>

    ";
        // line 74
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 75
        yield "</head>
<body>

<!-- Navbar Start -->
<nav class=\"navbar navbar-expand-lg bg-white navbar-light sticky-top px-4\">
    <a href=\"";
        // line 80
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_home");
        yield "\" class=\"navbar-brand d-flex align-items-center\">
 <h1 class=\"m-0 text-primary d-flex align-items-center\">
  <img src=\"/assets/img/apple-touch-icon.png\" alt=\"Logo GymPro\" style=\"height: 40px; margin-right: 10px;\">
  <i class=\"far fa-sports me-3\"></i> RingChampion
</h1>


    </a>
    <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarCollapse\" aria-controls=\"navbarCollapse\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
        <span class=\"navbar-toggler-icon\"></span>
    </button>

    <div class=\"collapse navbar-collapse\" id=\"navbarCollapse\">
        <ul class=\"navbar-nav ms-auto mb-2 mb-lg-0 align-items-center\">
            <li class=\"nav-item\"><a href=\"";
        // line 94
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_home");
        yield "\" class=\"nav-link\">Dashboard</a></li>
               <li class=\"nav-item\"><a href=\"";
        // line 95
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_produit_index");
        yield "\" class=\"nav-link\">Produits</a></li>
            <li class=\"nav-item\"><a href=\"";
        // line 96
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonne_index");
        yield "\" class=\"nav-link\">Abonnés</a></li>
            <li class=\"nav-item\"><a href=\"";
        // line 97
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_paiement_index");
        yield "\" class=\"nav-link\">Paiements</a></li>
            <li class=\"nav-item\"><a href=\"";
        // line 98
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonnement_index");
        yield "\" class=\"nav-link\">Abonnements</a></li>
        </ul>

        <!-- User Profile Dropdown -->
        <ul class=\"navbar-nav ms-3\">
            <li class=\"nav-item dropdown\">
                <a class=\"nav-link nav-profile d-flex align-items-center dropdown-toggle\" href=\"#\" id=\"profileDropdown\" role=\"button\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">
                    <img src=\"";
        // line 105
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl((((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, true, false, 105), "profileImage", [], "any", true, true, false, 105) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 105, $this->source); })()), "user", [], "any", false, false, false, 105), "profileImage", [], "any", false, false, false, 105)))) ? (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 105, $this->source); })()), "user", [], "any", false, false, false, 105), "profileImage", [], "any", false, false, false, 105)) : ("img/default-avatar.jpg"))), "html", null, true);
        yield "\" alt=\"Profil\" class=\"rounded-circle me-2\" />
                    <span class=\"d-none d-md-block\">";
        // line 106
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 106, $this->source); })()), "user", [], "any", false, false, false, 106), "email", [], "any", false, false, false, 106), "html", null, true);
        yield "</span>
                </a>
                <ul class=\"dropdown-menu dropdown-menu-end\" aria-labelledby=\"profileDropdown\">
                    <li class=\"dropdown-header\">
                        <h6>";
        // line 110
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 110, $this->source); })()), "user", [], "any", false, false, false, 110), "email", [], "any", false, false, false, 110), "html", null, true);
        yield "</h6>
                        <span>Utilisateur</span>
                    </li>
                    <li><hr class=\"dropdown-divider\"></li>
                    <li>
                        <a class=\"dropdown-item d-flex align-items-center\" href=\"";
        // line 115
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("user_profile");
        yield "\">
                            <i class=\"bi bi-person me-2\"></i> Mon Profil
                        </a>
                    </li>
                    <li><hr class=\"dropdown-divider\"></li>
                    <li>
                        <a class=\"dropdown-item d-flex align-items-center\" href=\"";
        // line 121
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\">
                            <i class=\"bi bi-box-arrow-right me-2\"></i> Déconnexion
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
<!-- Navbar End -->

<main class=\"content\">
    ";
        // line 133
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 134
        yield "</main>

<!-- Footer Start -->
<!-- Footer Start -->
<footer class=\"bg-dark text-light mt-5 pt-5\">
    <div class=\"container py-5\">
        <div class=\"row g-5\">
            <div class=\"col-lg-6 col-md-6\">
                <h5 class=\"text-light mb-4\">Adresse</h5>
                <p><i class=\"fa fa-map-marker-alt me-3\"></i>Tunis, Tunisie</p>
                <p><i class=\"fa fa-phone-alt me-3\"></i>+216 12 334 567</p>
                <p><i class=\"fa fa-envelope me-3\"></i>RingChampion@gmail.com</p>
            </div>
            <div class=\"col-lg-6 col-md-6\">
                <h5 class=\"text-light mb-4\">Liens Rapides</h5>
                <a class=\"btn btn-link\" href=\"";
        // line 149
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("user_profile");
        yield "\">Mon Profil</a>
                <a class=\"btn btn-link\" href=\"";
        // line 150
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonne_index");
        yield "\">Liste Abonnés</a>
                <a class=\"btn btn-link\" href=\"";
        // line 151
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_paiement_index");
        yield "\">Liste Paiements</a>
                <a class=\"btn btn-link\" href=\"";
        // line 152
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonnement_index");
        yield "\">Liste Abonnements</a>
            </div>
        </div>
    </div>
    <div class=\"container text-center pb-3\">
        <p class=\"mb-0\">&copy; 2025 RingChampion. Tous droits réservés.</p>
    </div>
</footer>
<!-- Footer End -->
<!-- JavaScript Libraries -->
<script src=\"https://code.jquery.com/jquery-3.4.1.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js\"></script>
<script src=\"";
        // line 164
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("lib/wow/wow.min.js"), "html", null, true);
        yield "\"></script>
<script src=\"";
        // line 165
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("lib/easing/easing.min.js"), "html", null, true);
        yield "\"></script>
<script src=\"";
        // line 166
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("lib/waypoints/waypoints.min.js"), "html", null, true);
        yield "\"></script>
<script src=\"";
        // line 167
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("lib/owlcarousel/owl.carousel.min.js"), "html", null, true);
        yield "\"></script>
<script src=\"";
        // line 168
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("lib/tempusdominus/js/moment.min.js"), "html", null, true);
        yield "\"></script>
<script src=\"";
        // line 169
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("lib/tempusdominus/js/moment-timezone.min.js"), "html", null, true);
        yield "\"></script>
<script src=\"";
        // line 170
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"), "html", null, true);
        yield "\"></script>

<!-- Template Javascript -->
<script src=\"";
        // line 173
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("js/main.js"), "html", null, true);
        yield "\"></script>

";
        // line 175
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 176
        yield "</body>
</html>";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Receptionist - RingChampion";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 74
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 133
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 175
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  404 => 175,  382 => 133,  360 => 74,  337 => 6,  325 => 176,  323 => 175,  318 => 173,  312 => 170,  308 => 169,  304 => 168,  300 => 167,  296 => 166,  292 => 165,  288 => 164,  273 => 152,  269 => 151,  265 => 150,  261 => 149,  244 => 134,  242 => 133,  227 => 121,  218 => 115,  210 => 110,  203 => 106,  199 => 105,  189 => 98,  185 => 97,  181 => 96,  177 => 95,  173 => 94,  156 => 80,  149 => 75,  147 => 74,  93 => 23,  89 => 22,  83 => 19,  79 => 18,  75 => 17,  64 => 9,  58 => 6,  52 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/base_receptionist.html.twig #}
<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"utf-8\">
    <title>{% block title %}Receptionist - RingChampion{% endblock %}</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">

    <link rel=\"icon\" href=\"{{ asset('img/favicon.ico') }}\">

    <!-- Fonts & Icons -->
    <link href=\"https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700;900&display=swap\" rel=\"stylesheet\">
    <link href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css\" rel=\"stylesheet\">
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css\" rel=\"stylesheet\">

    <!-- Libraries -->
    <link href=\"{{ asset('lib/animate/animate.min.css') }}\" rel=\"stylesheet\">
    <link href=\"{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}\" rel=\"stylesheet\">
    <link href=\"{{ asset('lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}\" rel=\"stylesheet\">

    <!-- Bootstrap & Main CSS -->
    <link href=\"{{ asset('css/bootstrap.min.css') }}\" rel=\"stylesheet\">
    <link href=\"{{ asset('css/style.css') }}\" rel=\"stylesheet\">

    <style>
        /* Layout for sticky footer */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main.content {
            flex: 1 0 auto;
            padding: 1rem 2rem;
        }


        footer .container > .row > div h5 {
            font-size: 1.1rem;
            margin-bottom: 0.75rem;
        }

        footer .btn-link {
            padding: 0;
            margin-right: 0.3rem;
            font-size: 0.9rem;
        }

        footer p, footer a {
            margin-bottom: 0.25rem;
            color: #ccc;
        }

        /* Profile dropdown styles */
        .nav-profile img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }
        .nav-profile .dropdown-toggle::after {
            margin-left: 0.25rem;
        }
        
    </style>

    {% block stylesheets %}{% endblock %}
</head>
<body>

<!-- Navbar Start -->
<nav class=\"navbar navbar-expand-lg bg-white navbar-light sticky-top px-4\">
    <a href=\"{{ path('receptionist_home') }}\" class=\"navbar-brand d-flex align-items-center\">
 <h1 class=\"m-0 text-primary d-flex align-items-center\">
  <img src=\"/assets/img/apple-touch-icon.png\" alt=\"Logo GymPro\" style=\"height: 40px; margin-right: 10px;\">
  <i class=\"far fa-sports me-3\"></i> RingChampion
</h1>


    </a>
    <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarCollapse\" aria-controls=\"navbarCollapse\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
        <span class=\"navbar-toggler-icon\"></span>
    </button>

    <div class=\"collapse navbar-collapse\" id=\"navbarCollapse\">
        <ul class=\"navbar-nav ms-auto mb-2 mb-lg-0 align-items-center\">
            <li class=\"nav-item\"><a href=\"{{ path('receptionist_home') }}\" class=\"nav-link\">Dashboard</a></li>
               <li class=\"nav-item\"><a href=\"{{ path('receptionist_produit_index') }}\" class=\"nav-link\">Produits</a></li>
            <li class=\"nav-item\"><a href=\"{{ path('receptionist_abonne_index') }}\" class=\"nav-link\">Abonnés</a></li>
            <li class=\"nav-item\"><a href=\"{{ path('receptionist_paiement_index') }}\" class=\"nav-link\">Paiements</a></li>
            <li class=\"nav-item\"><a href=\"{{ path('receptionist_abonnement_index') }}\" class=\"nav-link\">Abonnements</a></li>
        </ul>

        <!-- User Profile Dropdown -->
        <ul class=\"navbar-nav ms-3\">
            <li class=\"nav-item dropdown\">
                <a class=\"nav-link nav-profile d-flex align-items-center dropdown-toggle\" href=\"#\" id=\"profileDropdown\" role=\"button\" data-bs-toggle=\"dropdown\" aria-expanded=\"false\">
                    <img src=\"{{ asset(app.user.profileImage ?? 'img/default-avatar.jpg') }}\" alt=\"Profil\" class=\"rounded-circle me-2\" />
                    <span class=\"d-none d-md-block\">{{ app.user.email }}</span>
                </a>
                <ul class=\"dropdown-menu dropdown-menu-end\" aria-labelledby=\"profileDropdown\">
                    <li class=\"dropdown-header\">
                        <h6>{{ app.user.email }}</h6>
                        <span>Utilisateur</span>
                    </li>
                    <li><hr class=\"dropdown-divider\"></li>
                    <li>
                        <a class=\"dropdown-item d-flex align-items-center\" href=\"{{ path('user_profile') }}\">
                            <i class=\"bi bi-person me-2\"></i> Mon Profil
                        </a>
                    </li>
                    <li><hr class=\"dropdown-divider\"></li>
                    <li>
                        <a class=\"dropdown-item d-flex align-items-center\" href=\"{{ path('app_logout') }}\">
                            <i class=\"bi bi-box-arrow-right me-2\"></i> Déconnexion
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
<!-- Navbar End -->

<main class=\"content\">
    {% block body %}{% endblock %}
</main>

<!-- Footer Start -->
<!-- Footer Start -->
<footer class=\"bg-dark text-light mt-5 pt-5\">
    <div class=\"container py-5\">
        <div class=\"row g-5\">
            <div class=\"col-lg-6 col-md-6\">
                <h5 class=\"text-light mb-4\">Adresse</h5>
                <p><i class=\"fa fa-map-marker-alt me-3\"></i>Tunis, Tunisie</p>
                <p><i class=\"fa fa-phone-alt me-3\"></i>+216 12 334 567</p>
                <p><i class=\"fa fa-envelope me-3\"></i>RingChampion@gmail.com</p>
            </div>
            <div class=\"col-lg-6 col-md-6\">
                <h5 class=\"text-light mb-4\">Liens Rapides</h5>
                <a class=\"btn btn-link\" href=\"{{ path('user_profile') }}\">Mon Profil</a>
                <a class=\"btn btn-link\" href=\"{{ path('receptionist_abonne_index') }}\">Liste Abonnés</a>
                <a class=\"btn btn-link\" href=\"{{ path('receptionist_paiement_index') }}\">Liste Paiements</a>
                <a class=\"btn btn-link\" href=\"{{ path('receptionist_abonnement_index') }}\">Liste Abonnements</a>
            </div>
        </div>
    </div>
    <div class=\"container text-center pb-3\">
        <p class=\"mb-0\">&copy; 2025 RingChampion. Tous droits réservés.</p>
    </div>
</footer>
<!-- Footer End -->
<!-- JavaScript Libraries -->
<script src=\"https://code.jquery.com/jquery-3.4.1.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js\"></script>
<script src=\"{{ asset('lib/wow/wow.min.js') }}\"></script>
<script src=\"{{ asset('lib/easing/easing.min.js') }}\"></script>
<script src=\"{{ asset('lib/waypoints/waypoints.min.js') }}\"></script>
<script src=\"{{ asset('lib/owlcarousel/owl.carousel.min.js') }}\"></script>
<script src=\"{{ asset('lib/tempusdominus/js/moment.min.js') }}\"></script>
<script src=\"{{ asset('lib/tempusdominus/js/moment-timezone.min.js') }}\"></script>
<script src=\"{{ asset('lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}\"></script>

<!-- Template Javascript -->
<script src=\"{{ asset('js/main.js') }}\"></script>

{% block javascripts %}{% endblock %}
</body>
</html>", "base.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\base.html.twig");
    }
}

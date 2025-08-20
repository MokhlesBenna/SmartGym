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

/* security/login.html.twig */
class __TwigTemplate_6c268313c8ef285f7fb73044e9cfc878 extends Template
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
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

        // line 2
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>Connexion | MaintenancePro</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">

    <!-- Google Fonts -->
    <link href=\"https://fonts.googleapis.com/css?family=Nunito:300,400,600,700&display=swap\" rel=\"stylesheet\">
    <link href=\"";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("assets/vendor/bootstrap/css/bootstrap.min.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <link href=\"";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("assets/vendor/bootstrap-icons/bootstrap-icons.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            padding: 30px;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .login-card h2 {
            font-weight: 700;
            color: #2c3e50;
        }

        .login-card .btn-primary {
            background-color: #006eff;
            border-color: #006eff;
        }

        .login-card .form-label i {
            margin-right: 5px;
        }

        .login-card .form-check-label {
            font-size: 0.9rem;
        }

        .login-card .form-text {
            color: #dc3545;
            font-size: 0.875rem;
        }

        .login-card a {
            color: #006eff;
            text-decoration: none;
        }

        .login-card a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class=\"login-card\">
    <h2 class=\"text-center mb-4\">🔐 Connexion à votre compte</h2>

    ";
        // line 71
        if ((array_key_exists("error", $context) && (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 71, $this->source); })()))) {
            // line 72
            yield "        <div class=\"alert alert-danger\">
            <strong>Erreur :</strong>
            ";
            // line 74
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["error"] ?? null), "messageKey", [], "any", true, true, false, 74)) {
                // line 75
                yield "                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 75, $this->source); })()), "messageKey", [], "any", false, false, false, 75), ((CoreExtension::getAttribute($this->env, $this->source, ($context["error"] ?? null), "messageData", [], "any", true, true, false, 75)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 75, $this->source); })()), "messageData", [], "any", false, false, false, 75), [])) : ([])), "security"), "html", null, true);
                yield "
            ";
            } else {
                // line 77
                yield "                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 77, $this->source); })()));
                yield "
            ";
            }
            // line 79
            yield "        </div>
    ";
        }
        // line 81
        yield "
    <form method=\"POST\" action=\"";
        // line 82
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\">
        <div class=\"form-group mb-3\">
            <label for=\"email\" class=\"form-label\"><i class=\"bi bi-envelope\"></i> Adresse Email</label>
            <input type=\"email\" id=\"email\" name=\"email\"
                   class=\"form-control";
        // line 86
        if (((array_key_exists("error", $context) && CoreExtension::getAttribute($this->env, $this->source, ($context["error"] ?? null), "messageKey", [], "any", true, true, false, 86)) && CoreExtension::inFilter("email", CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 86, $this->source); })()), "messageKey", [], "any", false, false, false, 86)))) {
            yield " is-invalid";
        }
        yield "\"
                   value=\"";
        // line 87
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["last_username"]) || array_key_exists("last_username", $context) ? $context["last_username"] : (function () { throw new RuntimeError('Variable "last_username" does not exist.', 87, $this->source); })()), "html", null, true);
        yield "\" autofocus autocomplete=\"username\">
            ";
        // line 88
        if (((array_key_exists("error", $context) && CoreExtension::getAttribute($this->env, $this->source, ($context["error"] ?? null), "messageKey", [], "any", true, true, false, 88)) && CoreExtension::inFilter("email", CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 88, $this->source); })()), "messageKey", [], "any", false, false, false, 88)))) {
            // line 89
            yield "                <div class=\"form-text\">Adresse email invalide.</div>
            ";
        }
        // line 91
        yield "        </div>

        <div class=\"form-group mb-3\">
            <label for=\"password\" class=\"form-label\"><i class=\"bi bi-lock\"></i> Mot de passe</label>
            <div class=\"input-group\">
                <input type=\"password\" id=\"password\" name=\"password\"
                       class=\"form-control";
        // line 97
        if (((array_key_exists("error", $context) && CoreExtension::getAttribute($this->env, $this->source, ($context["error"] ?? null), "messageKey", [], "any", true, true, false, 97)) && CoreExtension::inFilter("password", CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 97, $this->source); })()), "messageKey", [], "any", false, false, false, 97)))) {
            yield " is-invalid";
        }
        yield "\"
                       autocomplete=\"current-password\">
                <button class=\"btn btn-outline-secondary\" type=\"button\" onclick=\"togglePasswordVisibility()\">
                    <i class=\"bi bi-eye\"></i>
                </button>
            </div>
            ";
        // line 103
        if (((array_key_exists("error", $context) && CoreExtension::getAttribute($this->env, $this->source, ($context["error"] ?? null), "messageKey", [], "any", true, true, false, 103)) && CoreExtension::inFilter("password", CoreExtension::getAttribute($this->env, $this->source, (isset($context["error"]) || array_key_exists("error", $context) ? $context["error"] : (function () { throw new RuntimeError('Variable "error" does not exist.', 103, $this->source); })()), "messageKey", [], "any", false, false, false, 103)))) {
            // line 104
            yield "                <div class=\"form-text\">Mot de passe invalide.</div>
            ";
        }
        // line 106
        yield "        </div>

        <div class=\"form-group mb-3\">
            <label for=\"user_type\" class=\"form-label\"><i class=\"bi bi-person-circle\"></i> Se connecter en tant que</label>
            <select id=\"user_type\" name=\"user_type\" class=\"form-select\" required>
                <option value=\"admin\" ";
        // line 111
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 111, $this->source); })()), "request", [], "any", false, false, false, 111), "get", ["user_type"], "method", false, false, false, 111) == "admin")) {
            yield "selected";
        }
        yield ">Admin</option>
                <option value=\"Receptionist\" ";
        // line 112
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 112, $this->source); })()), "request", [], "any", false, false, false, 112), "get", ["user_type"], "method", false, false, false, 112) != "admin")) {
            yield "selected";
        }
        yield ">Receptionist</option>
            </select>
        </div>

        <button type=\"submit\" class=\"btn btn-primary w-100\">🔓 Connexion</button>
    </form>

    <div class=\"text-center mt-3\">
        Pas encore de compte ? <a href=\"";
        // line 120
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_register");
        yield "\">Créer un compte</a>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
    }
</script>

</body>
</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "security/login.html.twig";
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
        return array (  226 => 120,  213 => 112,  207 => 111,  200 => 106,  196 => 104,  194 => 103,  183 => 97,  175 => 91,  171 => 89,  169 => 88,  165 => 87,  159 => 86,  152 => 82,  149 => 81,  145 => 79,  139 => 77,  133 => 75,  131 => 74,  127 => 72,  125 => 71,  63 => 12,  59 => 11,  48 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/security/login.html.twig #}
<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>Connexion | MaintenancePro</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">

    <!-- Google Fonts -->
    <link href=\"https://fonts.googleapis.com/css?family=Nunito:300,400,600,700&display=swap\" rel=\"stylesheet\">
    <link href=\"{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}\" rel=\"stylesheet\">
    <link href=\"{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}\" rel=\"stylesheet\">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
            padding: 30px;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .login-card h2 {
            font-weight: 700;
            color: #2c3e50;
        }

        .login-card .btn-primary {
            background-color: #006eff;
            border-color: #006eff;
        }

        .login-card .form-label i {
            margin-right: 5px;
        }

        .login-card .form-check-label {
            font-size: 0.9rem;
        }

        .login-card .form-text {
            color: #dc3545;
            font-size: 0.875rem;
        }

        .login-card a {
            color: #006eff;
            text-decoration: none;
        }

        .login-card a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class=\"login-card\">
    <h2 class=\"text-center mb-4\">🔐 Connexion à votre compte</h2>

    {% if error is defined and error %}
        <div class=\"alert alert-danger\">
            <strong>Erreur :</strong>
            {% if error.messageKey is defined %}
                {{ error.messageKey|trans(error.messageData|default({}), 'security') }}
            {% else %}
                {{ error|e }}
            {% endif %}
        </div>
    {% endif %}

    <form method=\"POST\" action=\"{{ path('app_login') }}\">
        <div class=\"form-group mb-3\">
            <label for=\"email\" class=\"form-label\"><i class=\"bi bi-envelope\"></i> Adresse Email</label>
            <input type=\"email\" id=\"email\" name=\"email\"
                   class=\"form-control{% if error is defined and error.messageKey is defined and 'email' in error.messageKey %} is-invalid{% endif %}\"
                   value=\"{{ last_username }}\" autofocus autocomplete=\"username\">
            {% if error is defined and error.messageKey is defined and 'email' in error.messageKey %}
                <div class=\"form-text\">Adresse email invalide.</div>
            {% endif %}
        </div>

        <div class=\"form-group mb-3\">
            <label for=\"password\" class=\"form-label\"><i class=\"bi bi-lock\"></i> Mot de passe</label>
            <div class=\"input-group\">
                <input type=\"password\" id=\"password\" name=\"password\"
                       class=\"form-control{% if error is defined and error.messageKey is defined and 'password' in error.messageKey %} is-invalid{% endif %}\"
                       autocomplete=\"current-password\">
                <button class=\"btn btn-outline-secondary\" type=\"button\" onclick=\"togglePasswordVisibility()\">
                    <i class=\"bi bi-eye\"></i>
                </button>
            </div>
            {% if error is defined and error.messageKey is defined and 'password' in error.messageKey %}
                <div class=\"form-text\">Mot de passe invalide.</div>
            {% endif %}
        </div>

        <div class=\"form-group mb-3\">
            <label for=\"user_type\" class=\"form-label\"><i class=\"bi bi-person-circle\"></i> Se connecter en tant que</label>
            <select id=\"user_type\" name=\"user_type\" class=\"form-select\" required>
                <option value=\"admin\" {% if app.request.get('user_type') == 'admin' %}selected{% endif %}>Admin</option>
                <option value=\"Receptionist\" {% if app.request.get('user_type') != 'admin' %}selected{% endif %}>Receptionist</option>
            </select>
        </div>

        <button type=\"submit\" class=\"btn btn-primary w-100\">🔓 Connexion</button>
    </form>

    <div class=\"text-center mt-3\">
        Pas encore de compte ? <a href=\"{{ path('app_register') }}\">Créer un compte</a>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
    }
</script>

</body>
</html>
", "security/login.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\security\\login.html.twig");
    }
}

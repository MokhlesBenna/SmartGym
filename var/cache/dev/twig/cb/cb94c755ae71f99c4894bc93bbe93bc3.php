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

/* registration/index.html.twig */
class __TwigTemplate_667c4526ac6279230fd30e2e8d8dd5ee extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "registration/index.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>Inscription | MaintenancePro</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">

    <!-- Google Fonts -->
    <link href=\"https://fonts.googleapis.com/css?family=Nunito:300,400,600,700&display=swap\" rel=\"stylesheet\">

    <!-- Bootstrap & Icons -->
    <link href=\"";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("assets/vendor/bootstrap/css/bootstrap.min.css"), "html", null, true);
        yield "\" rel=\"stylesheet\">
    <link href=\"";
        // line 13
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

        .login-card .btn-success {
            background-color: #198754;
            border-color: #198754;
        }

        .login-card .btn-success:hover {
            background-color: #157347;
            border-color: #146c43;
        }

        .login-card .form-label i {
            margin-right: 5px;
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
    <h2 class=\"text-center mb-4\">📝 Créer votre compte</h2>

    ";
        // line 73
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 73, $this->source); })()), "flashes", ["error"], "method", false, false, false, 73));
        foreach ($context['_seq'] as $context["_key"] => $context["flash_error"]) {
            // line 74
            yield "        <div class=\"alert alert-danger\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["flash_error"], "html", null, true);
            yield "</div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['flash_error'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 76
        yield "
    ";
        // line 77
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 77, $this->source); })()), "flashes", ["success"], "method", false, false, false, 77));
        foreach ($context['_seq'] as $context["_key"] => $context["flash_success"]) {
            // line 78
            yield "        <div class=\"alert alert-success\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["flash_success"], "html", null, true);
            yield "</div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['flash_success'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 80
        yield "
    ";
        // line 81
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 81, $this->source); })()), 'form_start');
        yield "

        <div class=\"form-group mb-3\">
            ";
        // line 84
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 84, $this->source); })()), "user_type", [], "any", false, false, false, 84), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
            ";
        // line 85
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 85, $this->source); })()), "user_type", [], "any", false, false, false, 85), 'widget', ["attr" => ["class" => "form-select"]]);
        yield "
            ";
        // line 86
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 86, $this->source); })()), "user_type", [], "any", false, false, false, 86), 'errors');
        yield "
        </div>

        <div class=\"form-group mb-3\">
            ";
        // line 90
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 90, $this->source); })()), "email", [], "any", false, false, false, 90), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
            ";
        // line 91
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 91, $this->source); })()), "email", [], "any", false, false, false, 91), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 92
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 92, $this->source); })()), "email", [], "any", false, false, false, 92), 'errors');
        yield "
        </div>

        <div class=\"form-group mb-3\">
            ";
        // line 96
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 96, $this->source); })()), "password", [], "any", false, false, false, 96), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
            <div class=\"input-group\">
                ";
        // line 98
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 98, $this->source); })()), "password", [], "any", false, false, false, 98), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                <button class=\"btn btn-outline-secondary\" type=\"button\" onclick=\"togglePasswordVisibility()\">
                    <i class=\"bi bi-eye\"></i>
                </button>
            </div>
            ";
        // line 103
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 103, $this->source); })()), "password", [], "any", false, false, false, 103), 'errors');
        yield "
        </div>

        <div class=\"form-group mb-3\">
            ";
        // line 107
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 107, $this->source); })()), "nom", [], "any", false, false, false, 107), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
            ";
        // line 108
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 108, $this->source); })()), "nom", [], "any", false, false, false, 108), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 109
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 109, $this->source); })()), "nom", [], "any", false, false, false, 109), 'errors');
        yield "
        </div>

        <div class=\"form-group mb-3\">
            ";
        // line 113
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 113, $this->source); })()), "prenom", [], "any", false, false, false, 113), 'label', ["label_attr" => ["class" => "form-label"]]);
        yield "
            ";
        // line 114
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 114, $this->source); })()), "prenom", [], "any", false, false, false, 114), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
            ";
        // line 115
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 115, $this->source); })()), "prenom", [], "any", false, false, false, 115), 'errors');
        yield "
        </div>


    

        <button type=\"submit\" class=\"btn btn-success w-100\">✅ S'inscrire</button>

    ";
        // line 123
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["registrationForm"]) || array_key_exists("registrationForm", $context) ? $context["registrationForm"] : (function () { throw new RuntimeError('Variable "registrationForm" does not exist.', 123, $this->source); })()), 'form_end');
        yield "

    <div class=\"text-center mt-3\">
        Vous avez déjà un compte ? <a href=\"";
        // line 126
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
        yield "\">Connectez-vous ici</a>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.querySelector('input[type=\"password\"]');
        passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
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
        return "registration/index.html.twig";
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
        return array (  256 => 126,  250 => 123,  239 => 115,  235 => 114,  231 => 113,  224 => 109,  220 => 108,  216 => 107,  209 => 103,  201 => 98,  196 => 96,  189 => 92,  185 => 91,  181 => 90,  174 => 86,  170 => 85,  166 => 84,  160 => 81,  157 => 80,  148 => 78,  144 => 77,  141 => 76,  132 => 74,  128 => 73,  65 => 13,  61 => 12,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>Inscription | MaintenancePro</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">

    <!-- Google Fonts -->
    <link href=\"https://fonts.googleapis.com/css?family=Nunito:300,400,600,700&display=swap\" rel=\"stylesheet\">

    <!-- Bootstrap & Icons -->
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

        .login-card .btn-success {
            background-color: #198754;
            border-color: #198754;
        }

        .login-card .btn-success:hover {
            background-color: #157347;
            border-color: #146c43;
        }

        .login-card .form-label i {
            margin-right: 5px;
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
    <h2 class=\"text-center mb-4\">📝 Créer votre compte</h2>

    {% for flash_error in app.flashes('error') %}
        <div class=\"alert alert-danger\">{{ flash_error }}</div>
    {% endfor %}

    {% for flash_success in app.flashes('success') %}
        <div class=\"alert alert-success\">{{ flash_success }}</div>
    {% endfor %}

    {{ form_start(registrationForm) }}

        <div class=\"form-group mb-3\">
            {{ form_label(registrationForm.user_type, null, {'label_attr': {'class': 'form-label'}}) }}
            {{ form_widget(registrationForm.user_type, {'attr': {'class': 'form-select'}}) }}
            {{ form_errors(registrationForm.user_type) }}
        </div>

        <div class=\"form-group mb-3\">
            {{ form_label(registrationForm.email, null, {'label_attr': {'class': 'form-label'}}) }}
            {{ form_widget(registrationForm.email, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(registrationForm.email) }}
        </div>

        <div class=\"form-group mb-3\">
            {{ form_label(registrationForm.password, null, {'label_attr': {'class': 'form-label'}}) }}
            <div class=\"input-group\">
                {{ form_widget(registrationForm.password, {'attr': {'class': 'form-control'}}) }}
                <button class=\"btn btn-outline-secondary\" type=\"button\" onclick=\"togglePasswordVisibility()\">
                    <i class=\"bi bi-eye\"></i>
                </button>
            </div>
            {{ form_errors(registrationForm.password) }}
        </div>

        <div class=\"form-group mb-3\">
            {{ form_label(registrationForm.nom, null, {'label_attr': {'class': 'form-label'}}) }}
            {{ form_widget(registrationForm.nom, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(registrationForm.nom) }}
        </div>

        <div class=\"form-group mb-3\">
            {{ form_label(registrationForm.prenom, null, {'label_attr': {'class': 'form-label'}}) }}
            {{ form_widget(registrationForm.prenom, {'attr': {'class': 'form-control'}}) }}
            {{ form_errors(registrationForm.prenom) }}
        </div>


    

        <button type=\"submit\" class=\"btn btn-success w-100\">✅ S'inscrire</button>

    {{ form_end(registrationForm) }}

    <div class=\"text-center mt-3\">
        Vous avez déjà un compte ? <a href=\"{{ path('app_login') }}\">Connectez-vous ici</a>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.querySelector('input[type=\"password\"]');
        passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
    }
</script>

</body>
</html>
", "registration/index.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\registration\\index.html.twig");
    }
}

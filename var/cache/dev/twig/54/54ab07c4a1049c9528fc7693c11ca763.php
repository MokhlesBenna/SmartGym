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

/* technicien/TechnicianProfile.html.twig */
class __TwigTemplate_567b2393789982321e7f618405bde73b extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "technicien/TechnicianProfile.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "technicien/TechnicianProfile.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "technicien/TechnicianProfile.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        yield "Mon Profil";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "<div class=\"container mt-5\">
    <div class=\"row justify-content-center\">
        <div class=\"col-md-8\">
            <div class=\"card border-0 shadow-lg\">
                <div class=\"card-header bg-primary text-white text-center rounded-top\">
                    <h4 class=\"mb-0\">Mon Profil</h4>
                </div>
                <div class=\"card-body text-center\">

                    <div class=\"position-relative d-inline-block\">
                        <img src=\"";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 16, $this->source); })()), "user", [], "any", false, false, false, 16), "profileImage", [], "any", false, false, false, 16)) ? (("uploads/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 16, $this->source); })()), "user", [], "any", false, false, false, 16), "profileImage", [], "any", false, false, false, 16))) : ("img/user-default.png"))), "html", null, true);
        yield "\" 
                             alt=\"Photo de profil\" 
                             class=\"rounded-circle shadow-sm\" 
                             width=\"120\" height=\"120\" 
                             style=\"object-fit: cover;\" 
                             id=\"profilePreview\">

                        <form method=\"post\" enctype=\"multipart/form-data\" 
                              action=\"";
        // line 24
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("Receptionist_update_profile_image");
        yield "\" 
                              id=\"imageUploadForm\">
                            <label for=\"profileImage\" class=\"position-absolute bottom-0 end-0 translate-middle p-1 bg-white border rounded-circle\" title=\"Changer l'image\">
                                <i class=\"bi bi-camera\"></i>
                                <input type=\"file\" id=\"profileImage\" name=\"profileImage\" class=\"d-none\" accept=\"image/*\" onchange=\"handleImageSelect()\">
                            </label>

                            <div id=\"actionButtons\" class=\"mt-3\" style=\"display: none;\">
                                <button type=\"submit\" class=\"btn btn-success btn-sm me-2\">
                                    <i class=\"bi bi-check-circle\"></i> Enregistrer
                                </button>
                                <button type=\"button\" class=\"btn btn-secondary btn-sm\" onclick=\"cancelImageChange()\">
                                    <i class=\"bi bi-x-circle\"></i> Annuler
                                </button>
                            </div>
                        </form>
                    </div>

                    <h5 class=\"mt-3\">Receptionist</h5>
                    <p class=\"text-muted\">";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 43, $this->source); })()), "user", [], "any", false, false, false, 43), "email", [], "any", false, false, false, 43), "html", null, true);
        yield "</p>
                    <span class=\"badge bg-secondary\">";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 44, $this->source); })()), "user", [], "any", false, false, false, 44), "roles", [], "any", false, false, false, 44), ", "), "html", null, true);
        yield "</span>

                    <hr>

                    <div class=\"text-start px-4\">
                        <p><i class=\"bi bi-envelope\"></i> <strong>Email :</strong> ";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 49, $this->source); })()), "user", [], "any", false, false, false, 49), "email", [], "any", false, false, false, 49), "html", null, true);
        yield "</p>
                        <p><i class=\"bi bi-person\"></i> <strong>Nom :</strong> ";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 50, $this->source); })()), "user", [], "any", false, false, false, 50), "nom", [], "any", false, false, false, 50), "html", null, true);
        yield "</p>
                        <p><i class=\"bi bi-person\"></i> <strong>Prénom :</strong> ";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 51, $this->source); })()), "user", [], "any", false, false, false, 51), "prenom", [], "any", false, false, false, 51), "html", null, true);
        yield "</p>
                        <p><i class=\"bi bi-geo-alt\"></i> <strong>Localisation :</strong> ";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 52, $this->source); })()), "user", [], "any", false, false, false, 52), "localisation", [], "any", false, false, false, 52), "html", null, true);
        yield "</p>
                        <p><i class=\"bi bi-phone\"></i> <strong>Téléphone :</strong> ";
        // line 53
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 53, $this->source); })()), "user", [], "any", false, false, false, 53), "telephone", [], "any", false, false, false, 53), "html", null, true);
        yield "</p>
                        <p><i class=\"bi bi-wrench\"></i> <strong>Spécialité :</strong> ";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 54, $this->source); })()), "user", [], "any", false, false, false, 54), "specialite", [], "any", false, false, false, 54), "html", null, true);
        yield "</p>
                    </div>

                  <a href=\"";
        // line 57
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("Receptionist_change_password");
        yield "\" class=\"btn btn-outline-primary mt-3\">
    <i class=\"bi bi-key\"></i> Modifier le mot de passe
</a>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const originalSrc = \"";
        // line 68
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 68, $this->source); })()), "user", [], "any", false, false, false, 68), "profileImage", [], "any", false, false, false, 68)) ? (("uploads/" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 68, $this->source); })()), "user", [], "any", false, false, false, 68), "profileImage", [], "any", false, false, false, 68))) : ("img/user-default.png"))), "html", null, true);
        yield "\";

    function handleImageSelect() {
        const input = document.getElementById('profileImage');
        const preview = document.getElementById('profilePreview');
        const buttons = document.getElementById('actionButtons');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                buttons.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function cancelImageChange() {
        const input = document.getElementById('profileImage');
        const preview = document.getElementById('profilePreview');
        const buttons = document.getElementById('actionButtons');

        input.value = '';
        preview.src = originalSrc;
        buttons.style.display = 'none';
    }
</script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "technicien/TechnicianProfile.html.twig";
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
        return array (  197 => 68,  183 => 57,  177 => 54,  173 => 53,  169 => 52,  165 => 51,  161 => 50,  157 => 49,  149 => 44,  145 => 43,  123 => 24,  112 => 16,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mon Profil{% endblock %}

{% block body %}
<div class=\"container mt-5\">
    <div class=\"row justify-content-center\">
        <div class=\"col-md-8\">
            <div class=\"card border-0 shadow-lg\">
                <div class=\"card-header bg-primary text-white text-center rounded-top\">
                    <h4 class=\"mb-0\">Mon Profil</h4>
                </div>
                <div class=\"card-body text-center\">

                    <div class=\"position-relative d-inline-block\">
                        <img src=\"{{ asset(app.user.profileImage ? 'uploads/' ~ app.user.profileImage : 'img/user-default.png') }}\" 
                             alt=\"Photo de profil\" 
                             class=\"rounded-circle shadow-sm\" 
                             width=\"120\" height=\"120\" 
                             style=\"object-fit: cover;\" 
                             id=\"profilePreview\">

                        <form method=\"post\" enctype=\"multipart/form-data\" 
                              action=\"{{ path('Receptionist_update_profile_image') }}\" 
                              id=\"imageUploadForm\">
                            <label for=\"profileImage\" class=\"position-absolute bottom-0 end-0 translate-middle p-1 bg-white border rounded-circle\" title=\"Changer l'image\">
                                <i class=\"bi bi-camera\"></i>
                                <input type=\"file\" id=\"profileImage\" name=\"profileImage\" class=\"d-none\" accept=\"image/*\" onchange=\"handleImageSelect()\">
                            </label>

                            <div id=\"actionButtons\" class=\"mt-3\" style=\"display: none;\">
                                <button type=\"submit\" class=\"btn btn-success btn-sm me-2\">
                                    <i class=\"bi bi-check-circle\"></i> Enregistrer
                                </button>
                                <button type=\"button\" class=\"btn btn-secondary btn-sm\" onclick=\"cancelImageChange()\">
                                    <i class=\"bi bi-x-circle\"></i> Annuler
                                </button>
                            </div>
                        </form>
                    </div>

                    <h5 class=\"mt-3\">Receptionist</h5>
                    <p class=\"text-muted\">{{ app.user.email }}</p>
                    <span class=\"badge bg-secondary\">{{ app.user.roles|join(', ') }}</span>

                    <hr>

                    <div class=\"text-start px-4\">
                        <p><i class=\"bi bi-envelope\"></i> <strong>Email :</strong> {{ app.user.email }}</p>
                        <p><i class=\"bi bi-person\"></i> <strong>Nom :</strong> {{ app.user.nom }}</p>
                        <p><i class=\"bi bi-person\"></i> <strong>Prénom :</strong> {{ app.user.prenom }}</p>
                        <p><i class=\"bi bi-geo-alt\"></i> <strong>Localisation :</strong> {{ app.user.localisation }}</p>
                        <p><i class=\"bi bi-phone\"></i> <strong>Téléphone :</strong> {{ app.user.telephone }}</p>
                        <p><i class=\"bi bi-wrench\"></i> <strong>Spécialité :</strong> {{ app.user.specialite }}</p>
                    </div>

                  <a href=\"{{ path('Receptionist_change_password') }}\" class=\"btn btn-outline-primary mt-3\">
    <i class=\"bi bi-key\"></i> Modifier le mot de passe
</a>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const originalSrc = \"{{ asset(app.user.profileImage ? 'uploads/' ~ app.user.profileImage : 'img/user-default.png') }}\";

    function handleImageSelect() {
        const input = document.getElementById('profileImage');
        const preview = document.getElementById('profilePreview');
        const buttons = document.getElementById('actionButtons');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                buttons.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function cancelImageChange() {
        const input = document.getElementById('profileImage');
        const preview = document.getElementById('profilePreview');
        const buttons = document.getElementById('actionButtons');

        input.value = '';
        preview.src = originalSrc;
        buttons.style.display = 'none';
    }
</script>
{% endblock %}
", "technicien/TechnicianProfile.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\technicien\\TechnicianProfile.html.twig");
    }
}

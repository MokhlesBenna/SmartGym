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

/* abonne/receptionist/show.html.twig */
class __TwigTemplate_61ce62c37957d1cfb2f7ef8b36cd80fa extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "abonne/receptionist/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "abonne/receptionist/show.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "abonne/receptionist/show.html.twig", 1);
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

        yield "Détail de l'abonné";
        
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
    <div class=\"card shadow-lg border-0 rounded-3\">
        <div class=\"card-header bg-primary text-white d-flex justify-content-between align-items-center\">
            <h4 class=\"mb-0\"><i class=\"bi bi-person-lines-fill\"></i> Détail de l'abonné</h4>
        </div>

        <div class=\"card-body\">
            <table class=\"table table-striped table-bordered mb-0\">
                <tbody>
                    <tr><th scope=\"row\">Nom</th><td>";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 15, $this->source); })()), "nom", [], "any", false, false, false, 15), "html", null, true);
        yield "</td></tr>
                    <tr><th scope=\"row\">Prénom</th><td>";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 16, $this->source); })()), "prenom", [], "any", false, false, false, 16), "html", null, true);
        yield "</td></tr>
                    <tr><th scope=\"row\">Sexe</th><td>";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 17, $this->source); })()), "sexe", [], "any", false, false, false, 17), "html", null, true);
        yield "</td></tr>
                    <tr><th scope=\"row\">Date de naissance</th><td>";
        // line 18
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 18, $this->source); })()), "dateNaissance", [], "any", false, false, false, 18)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 18, $this->source); })()), "dateNaissance", [], "any", false, false, false, 18), "Y-m-d"), "html", null, true)) : (""));
        yield "</td></tr>
                    <tr><th scope=\"row\">Sport</th><td>";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 19, $this->source); })()), "sport", [], "any", false, false, false, 19), "html", null, true);
        yield "</td></tr>
                    <tr><th scope=\"row\">Type de forfait</th><td>";
        // line 20
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 20, $this->source); })()), "forfait", [], "any", false, false, false, 20)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 20, $this->source); })()), "forfait", [], "any", false, false, false, 20), "nom", [], "any", false, false, false, 20), "html", null, true)) : (""));
        yield "</td></tr>
                    <tr><th scope=\"row\">Remarques santé</th><td>";
        // line 21
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 21, $this->source); })()), "remarquesSante", [], "any", false, false, false, 21)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 21, $this->source); })()), "remarquesSante", [], "any", false, false, false, 21), "html", null, true)) : ("Aucune"));
        yield "</td></tr>
                    <tr><th scope=\"row\">Date d'inscription</th><td>";
        // line 22
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 22, $this->source); })()), "dateInscription", [], "any", false, false, false, 22)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 22, $this->source); })()), "dateInscription", [], "any", false, false, false, 22), "Y-m-d"), "html", null, true)) : (""));
        yield "</td></tr>
                    <tr>
                        <th scope=\"row\">Statut</th>
                        <td>
                            ";
        // line 26
        $context["statusLabel"] = ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 26, $this->source); })()), "status", [], "any", false, false, false, 26)) ? (Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 26, $this->source); })()), "status", [], "any", false, false, false, 26))) : (""));
        // line 27
        yield "                            ";
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 27, $this->source); })()), "status", [], "any", false, false, false, 27) == "actif")) {
            // line 28
            yield "                                <span class=\"badge bg-success\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["statusLabel"]) || array_key_exists("statusLabel", $context) ? $context["statusLabel"] : (function () { throw new RuntimeError('Variable "statusLabel" does not exist.', 28, $this->source); })()), "html", null, true);
            yield "</span>
                            ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 29
(isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 29, $this->source); })()), "status", [], "any", false, false, false, 29) == "inactif")) {
            // line 30
            yield "                                <span class=\"badge bg-secondary\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["statusLabel"]) || array_key_exists("statusLabel", $context) ? $context["statusLabel"] : (function () { throw new RuntimeError('Variable "statusLabel" does not exist.', 30, $this->source); })()), "html", null, true);
            yield "</span>
                            ";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 31
(isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 31, $this->source); })()), "status", [], "any", false, false, false, 31) == "suspendu")) {
            // line 32
            yield "                                <span class=\"badge bg-warning text-dark\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["statusLabel"]) || array_key_exists("statusLabel", $context) ? $context["statusLabel"] : (function () { throw new RuntimeError('Variable "statusLabel" does not exist.', 32, $this->source); })()), "html", null, true);
            yield "</span>
                            ";
        } else {
            // line 34
            yield "                                <span class=\"badge bg-light text-dark\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["statusLabel"]) || array_key_exists("statusLabel", $context) ? $context["statusLabel"] : (function () { throw new RuntimeError('Variable "statusLabel" does not exist.', 34, $this->source); })()), "html", null, true);
            yield "</span>
                            ";
        }
        // line 36
        yield "                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class=\"card-footer d-flex align-items-center gap-2\">
            <a href=\"";
        // line 43
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonne_index");
        yield "\" class=\"btn btn-secondary\">
                <i class=\"bi bi-arrow-left\"></i> Retour
            </a>
            <a href=\"";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonne_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 46, $this->source); })()), "id", [], "any", false, false, false, 46)]), "html", null, true);
        yield "\" class=\"btn btn-warning\">
                <i class=\"bi bi-pencil-square\"></i> Modifier
            </a>
            <form method=\"post\" action=\"";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonne_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 49, $this->source); })()), "id", [], "any", false, false, false, 49)]), "html", null, true);
        yield "\"
                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer cet abonné ?');\"
                  style=\"display:inline-block;\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 52, $this->source); })()), "id", [], "any", false, false, false, 52))), "html", null, true);
        yield "\">
                <button class=\"btn btn-danger\">
                    <i class=\"bi bi-trash\"></i> Supprimer
                </button>
            </form>
        </div>
    </div>
</div>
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
        return "abonne/receptionist/show.html.twig";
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
        return array (  204 => 52,  198 => 49,  192 => 46,  186 => 43,  177 => 36,  171 => 34,  165 => 32,  163 => 31,  158 => 30,  156 => 29,  151 => 28,  148 => 27,  146 => 26,  139 => 22,  135 => 21,  131 => 20,  127 => 19,  123 => 18,  119 => 17,  115 => 16,  111 => 15,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Détail de l'abonné{% endblock %}

{% block body %}
<div class=\"container mt-5\">
    <div class=\"card shadow-lg border-0 rounded-3\">
        <div class=\"card-header bg-primary text-white d-flex justify-content-between align-items-center\">
            <h4 class=\"mb-0\"><i class=\"bi bi-person-lines-fill\"></i> Détail de l'abonné</h4>
        </div>

        <div class=\"card-body\">
            <table class=\"table table-striped table-bordered mb-0\">
                <tbody>
                    <tr><th scope=\"row\">Nom</th><td>{{ abonne.nom }}</td></tr>
                    <tr><th scope=\"row\">Prénom</th><td>{{ abonne.prenom }}</td></tr>
                    <tr><th scope=\"row\">Sexe</th><td>{{ abonne.sexe }}</td></tr>
                    <tr><th scope=\"row\">Date de naissance</th><td>{{ abonne.dateNaissance ? abonne.dateNaissance|date('Y-m-d') : '' }}</td></tr>
                    <tr><th scope=\"row\">Sport</th><td>{{ abonne.sport }}</td></tr>
                    <tr><th scope=\"row\">Type de forfait</th><td>{{ abonne.forfait ? abonne.forfait.nom : '' }}</td></tr>
                    <tr><th scope=\"row\">Remarques santé</th><td>{{ abonne.remarquesSante ?: 'Aucune' }}</td></tr>
                    <tr><th scope=\"row\">Date d'inscription</th><td>{{ abonne.dateInscription ? abonne.dateInscription|date('Y-m-d') : '' }}</td></tr>
                    <tr>
                        <th scope=\"row\">Statut</th>
                        <td>
                            {% set statusLabel = abonne.status ? abonne.status|capitalize : '' %}
                            {% if abonne.status == 'actif' %}
                                <span class=\"badge bg-success\">{{ statusLabel }}</span>
                            {% elseif abonne.status == 'inactif' %}
                                <span class=\"badge bg-secondary\">{{ statusLabel }}</span>
                            {% elseif abonne.status == 'suspendu' %}
                                <span class=\"badge bg-warning text-dark\">{{ statusLabel }}</span>
                            {% else %}
                                <span class=\"badge bg-light text-dark\">{{ statusLabel }}</span>
                            {% endif %}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class=\"card-footer d-flex align-items-center gap-2\">
            <a href=\"{{ path('receptionist_abonne_index') }}\" class=\"btn btn-secondary\">
                <i class=\"bi bi-arrow-left\"></i> Retour
            </a>
            <a href=\"{{ path('receptionist_abonne_edit', {'id': abonne.id}) }}\" class=\"btn btn-warning\">
                <i class=\"bi bi-pencil-square\"></i> Modifier
            </a>
            <form method=\"post\" action=\"{{ path('receptionist_abonne_delete', {'id': abonne.id}) }}\"
                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer cet abonné ?');\"
                  style=\"display:inline-block;\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete' ~ abonne.id) }}\">
                <button class=\"btn btn-danger\">
                    <i class=\"bi bi-trash\"></i> Supprimer
                </button>
            </form>
        </div>
    </div>
</div>
{% endblock %}
", "abonne/receptionist/show.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\abonne\\receptionist\\show.html.twig");
    }
}

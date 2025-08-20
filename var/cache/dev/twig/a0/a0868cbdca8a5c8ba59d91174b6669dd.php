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

/* abonnement/receptionist/show.html.twig */
class __TwigTemplate_449f390c36542b474722541d3da03fa9 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "abonnement/receptionist/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "abonnement/receptionist/show.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "abonnement/receptionist/show.html.twig", 1);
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

        yield "Détail de l'abonnement";
        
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
        <div class=\"card-header bg-transparent text-white d-flex align-items-center\">
            <h4 class=\"mb-0\"><i class=\"bi bi-card-list\"></i> Détail de l'abonnement</h4>
        </div>

        <div class=\"card-body\">
            <table class=\"table table-striped table-bordered mb-0\">
                <tbody>
                    <tr>
                        <th scope=\"row\">Nom</th>
                        <td>";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonnement"]) || array_key_exists("abonnement", $context) ? $context["abonnement"] : (function () { throw new RuntimeError('Variable "abonnement" does not exist.', 17, $this->source); })()), "nom", [], "any", false, false, false, 17), "html", null, true);
        yield "</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Prix</th>
                        <td>";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonnement"]) || array_key_exists("abonnement", $context) ? $context["abonnement"] : (function () { throw new RuntimeError('Variable "abonnement" does not exist.', 21, $this->source); })()), "prix", [], "any", false, false, false, 21), "html", null, true);
        yield " TND</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Durée (jours)</th>
                        <td>";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonnement"]) || array_key_exists("abonnement", $context) ? $context["abonnement"] : (function () { throw new RuntimeError('Variable "abonnement" does not exist.', 25, $this->source); })()), "dureeJours", [], "any", false, false, false, 25), "html", null, true);
        yield "</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Description</th>
                        <td>";
        // line 29
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonnement"]) || array_key_exists("abonnement", $context) ? $context["abonnement"] : (function () { throw new RuntimeError('Variable "abonnement" does not exist.', 29, $this->source); })()), "description", [], "any", false, false, false, 29)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonnement"]) || array_key_exists("abonnement", $context) ? $context["abonnement"] : (function () { throw new RuntimeError('Variable "abonnement" does not exist.', 29, $this->source); })()), "description", [], "any", false, false, false, 29), "html", null, true)) : ("Aucune"));
        yield "</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Forfait associé</th>
                        <td>";
        // line 33
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonnement"]) || array_key_exists("abonnement", $context) ? $context["abonnement"] : (function () { throw new RuntimeError('Variable "abonnement" does not exist.', 33, $this->source); })()), "forfait", [], "any", false, false, false, 33)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonnement"]) || array_key_exists("abonnement", $context) ? $context["abonnement"] : (function () { throw new RuntimeError('Variable "abonnement" does not exist.', 33, $this->source); })()), "forfait", [], "any", false, false, false, 33), "nom", [], "any", false, false, false, 33), "html", null, true)) : ("Aucun"));
        yield "</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class=\"card-footer d-flex align-items-center gap-2\">
            <a href=\"";
        // line 40
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonnement_index");
        yield "\" class=\"btn btn-secondary\">
                <i class=\"bi bi-arrow-left\"></i> Retour à la liste
            </a>
            <a href=\"";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonnement_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonnement"]) || array_key_exists("abonnement", $context) ? $context["abonnement"] : (function () { throw new RuntimeError('Variable "abonnement" does not exist.', 43, $this->source); })()), "id", [], "any", false, false, false, 43)]), "html", null, true);
        yield "\" class=\"btn btn-warning\">
                <i class=\"bi bi-pencil-square\"></i> Modifier
            </a>
            <form method=\"post\" action=\"";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonnement_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonnement"]) || array_key_exists("abonnement", $context) ? $context["abonnement"] : (function () { throw new RuntimeError('Variable "abonnement" does not exist.', 46, $this->source); })()), "id", [], "any", false, false, false, 46)]), "html", null, true);
        yield "\"
                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer cet abonnement ?');\"
                  style=\"display:inline-block;\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonnement"]) || array_key_exists("abonnement", $context) ? $context["abonnement"] : (function () { throw new RuntimeError('Variable "abonnement" does not exist.', 49, $this->source); })()), "id", [], "any", false, false, false, 49))), "html", null, true);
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
        return "abonnement/receptionist/show.html.twig";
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
        return array (  169 => 49,  163 => 46,  157 => 43,  151 => 40,  141 => 33,  134 => 29,  127 => 25,  120 => 21,  113 => 17,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Détail de l'abonnement{% endblock %}

{% block body %}
<div class=\"container mt-5\">
    <div class=\"card shadow-lg border-0 rounded-3\">
        <div class=\"card-header bg-transparent text-white d-flex align-items-center\">
            <h4 class=\"mb-0\"><i class=\"bi bi-card-list\"></i> Détail de l'abonnement</h4>
        </div>

        <div class=\"card-body\">
            <table class=\"table table-striped table-bordered mb-0\">
                <tbody>
                    <tr>
                        <th scope=\"row\">Nom</th>
                        <td>{{ abonnement.nom }}</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Prix</th>
                        <td>{{ abonnement.prix }} TND</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Durée (jours)</th>
                        <td>{{ abonnement.dureeJours }}</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Description</th>
                        <td>{{ abonnement.description ?: 'Aucune' }}</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Forfait associé</th>
                        <td>{{ abonnement.forfait ? abonnement.forfait.nom : 'Aucun' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class=\"card-footer d-flex align-items-center gap-2\">
            <a href=\"{{ path('receptionist_abonnement_index') }}\" class=\"btn btn-secondary\">
                <i class=\"bi bi-arrow-left\"></i> Retour à la liste
            </a>
            <a href=\"{{ path('receptionist_abonnement_edit', {'id': abonnement.id}) }}\" class=\"btn btn-warning\">
                <i class=\"bi bi-pencil-square\"></i> Modifier
            </a>
            <form method=\"post\" action=\"{{ path('receptionist_abonnement_delete', {'id': abonnement.id}) }}\"
                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer cet abonnement ?');\"
                  style=\"display:inline-block;\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete' ~ abonnement.id) }}\">
                <button class=\"btn btn-danger\">
                    <i class=\"bi bi-trash\"></i> Supprimer
                </button>
            </form>
        </div>
    </div>
</div>
{% endblock %}
", "abonnement/receptionist/show.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\abonnement\\receptionist\\show.html.twig");
    }
}

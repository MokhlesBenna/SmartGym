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

/* panne/show.html.twig */
class __TwigTemplate_83a9f0ce2b963e0830f8b80152ad6681 extends Template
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
        // line 2
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "panne/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "panne/show.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "panne/show.html.twig", 2);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 4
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

        yield "Détail de la Panne";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 6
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

        // line 7
        yield "<div class=\"container mt-5\">
    <div class=\"card shadow-sm login-card\">
        <div class=\"card-body\">
            <h2 class=\"text-center mb-4\">🔍 Détails de la Panne</h2>
            <table class=\"table table-bordered\">
                <tbody>
                    <tr>
                        <th>Identifiant</th>
                        <td>";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["panne"]) || array_key_exists("panne", $context) ? $context["panne"] : (function () { throw new RuntimeError('Variable "panne" does not exist.', 15, $this->source); })()), "id", [], "any", false, false, false, 15), "html", null, true);
        yield "</td>
                    </tr>
                    <tr>
                        <th>Date de la Panne</th>
                        <td>";
        // line 19
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["panne"]) || array_key_exists("panne", $context) ? $context["panne"] : (function () { throw new RuntimeError('Variable "panne" does not exist.', 19, $this->source); })()), "datePanne", [], "any", false, false, false, 19)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["panne"]) || array_key_exists("panne", $context) ? $context["panne"] : (function () { throw new RuntimeError('Variable "panne" does not exist.', 19, $this->source); })()), "datePanne", [], "any", false, false, false, 19), "Y-m-d H:i"), "html", null, true)) : ("Non spécifiée"));
        yield "</td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["panne"]) || array_key_exists("panne", $context) ? $context["panne"] : (function () { throw new RuntimeError('Variable "panne" does not exist.', 23, $this->source); })()), "description", [], "any", false, false, false, 23), "html", null, true);
        yield "</td>
                    </tr>
                    <tr>
                        <th>Gravité</th>
                        <td>";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["panne"]) || array_key_exists("panne", $context) ? $context["panne"] : (function () { throw new RuntimeError('Variable "panne" does not exist.', 27, $this->source); })()), "severite", [], "any", false, false, false, 27), "html", null, true);
        yield "</td>
                    </tr>
                    <tr>
                        <th>Statut</th>
                        <td>";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["panne"]) || array_key_exists("panne", $context) ? $context["panne"] : (function () { throw new RuntimeError('Variable "panne" does not exist.', 31, $this->source); })()), "statut", [], "any", false, false, false, 31), "html", null, true);
        yield "</td>
                    </tr>
                    <tr>
                        <th>Actions Nécessaires</th>
                        <td>";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["panne"]) || array_key_exists("panne", $context) ? $context["panne"] : (function () { throw new RuntimeError('Variable "panne" does not exist.', 35, $this->source); })()), "actionsNecessaires", [], "any", false, false, false, 35), "html", null, true);
        yield "</td>
                    </tr>
                    <tr>
                        <th>Date de Résolution</th>
                        <td>";
        // line 39
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["panne"]) || array_key_exists("panne", $context) ? $context["panne"] : (function () { throw new RuntimeError('Variable "panne" does not exist.', 39, $this->source); })()), "dateResolution", [], "any", false, false, false, 39)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["panne"]) || array_key_exists("panne", $context) ? $context["panne"] : (function () { throw new RuntimeError('Variable "panne" does not exist.', 39, $this->source); })()), "dateResolution", [], "any", false, false, false, 39), "Y-m-d H:i"), "html", null, true)) : ("Non résolue"));
        yield "</td>
                    </tr>
                </tbody>
            </table>

            <div class=\"d-flex justify-content-between mt-4 flex-wrap\">
                <a href=\"";
        // line 45
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("panne_index");
        yield "\" class=\"btn btn-outline-secondary mb-2\">⬅ Retour</a>
                <div class=\"d-flex gap-2\">
                    <a href=\"";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("panne_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["panne"]) || array_key_exists("panne", $context) ? $context["panne"] : (function () { throw new RuntimeError('Variable "panne" does not exist.', 47, $this->source); })()), "id", [], "any", false, false, false, 47)]), "html", null, true);
        yield "\" class=\"btn btn-primary\">✏️ Modifier</a>
                    ";
        // line 48
        yield Twig\Extension\CoreExtension::include($this->env, $context, "panne/_delete_form.html.twig");
        yield "
                </div>
            </div>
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
        return "panne/show.html.twig";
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
        return array (  170 => 48,  166 => 47,  161 => 45,  152 => 39,  145 => 35,  138 => 31,  131 => 27,  124 => 23,  117 => 19,  110 => 15,  100 => 7,  87 => 6,  64 => 4,  41 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/panne/show.html.twig #}
{% extends 'base.html.twig' %}

{% block title %}Détail de la Panne{% endblock %}

{% block body %}
<div class=\"container mt-5\">
    <div class=\"card shadow-sm login-card\">
        <div class=\"card-body\">
            <h2 class=\"text-center mb-4\">🔍 Détails de la Panne</h2>
            <table class=\"table table-bordered\">
                <tbody>
                    <tr>
                        <th>Identifiant</th>
                        <td>{{ panne.id }}</td>
                    </tr>
                    <tr>
                        <th>Date de la Panne</th>
                        <td>{{ panne.datePanne ? panne.datePanne|date('Y-m-d H:i') : 'Non spécifiée' }}</td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>{{ panne.description }}</td>
                    </tr>
                    <tr>
                        <th>Gravité</th>
                        <td>{{ panne.severite }}</td>
                    </tr>
                    <tr>
                        <th>Statut</th>
                        <td>{{ panne.statut }}</td>
                    </tr>
                    <tr>
                        <th>Actions Nécessaires</th>
                        <td>{{ panne.actionsNecessaires }}</td>
                    </tr>
                    <tr>
                        <th>Date de Résolution</th>
                        <td>{{ panne.dateResolution ? panne.dateResolution|date('Y-m-d H:i') : 'Non résolue' }}</td>
                    </tr>
                </tbody>
            </table>

            <div class=\"d-flex justify-content-between mt-4 flex-wrap\">
                <a href=\"{{ path('panne_index') }}\" class=\"btn btn-outline-secondary mb-2\">⬅ Retour</a>
                <div class=\"d-flex gap-2\">
                    <a href=\"{{ path('panne_edit', {'id': panne.id}) }}\" class=\"btn btn-primary\">✏️ Modifier</a>
                    {{ include('panne/_delete_form.html.twig') }}
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}
", "panne/show.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\panne\\show.html.twig");
    }
}

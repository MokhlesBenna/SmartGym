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

/* abonne/showadmin.html.twig */
class __TwigTemplate_8acc0492355dd411113a7551db60ddd7 extends Template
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
        return "baseBack.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "abonne/showadmin.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "abonne/showadmin.html.twig"));

        $this->parent = $this->loadTemplate("baseBack.html.twig", "abonne/showadmin.html.twig", 1);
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
        yield "<div class=\"container mt-4\">
    <h2>Détails de l'abonné</h2>

    <table class=\"table table-bordered mt-3\">
        <tr><th>Nom</th><td>";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 10, $this->source); })()), "nom", [], "any", false, false, false, 10), "html", null, true);
        yield "</td></tr>
        <tr><th>Prénom</th><td>";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 11, $this->source); })()), "prenom", [], "any", false, false, false, 11), "html", null, true);
        yield "</td></tr>
        <tr><th>Sexe</th><td>";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 12, $this->source); })()), "sexe", [], "any", false, false, false, 12), "html", null, true);
        yield "</td></tr>
        <tr><th>Date de naissance</th><td>";
        // line 13
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 13, $this->source); })()), "dateNaissance", [], "any", false, false, false, 13)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 13, $this->source); })()), "dateNaissance", [], "any", false, false, false, 13), "Y-m-d"), "html", null, true)) : ("Non renseignée"));
        yield "</td></tr>
        <tr><th>Sport</th><td>";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 14, $this->source); })()), "sport", [], "any", false, false, false, 14), "html", null, true);
        yield "</td></tr>
        <tr><th>";
        // line 15
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 15, $this->source); })()), "forfait", [], "any", false, false, false, 15)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 15, $this->source); })()), "forfait", [], "any", false, false, false, 15), "nom", [], "any", false, false, false, 15), "html", null, true)) : (""));
        yield "</th></tr>
        <tr><th>Remarques santé</th><td>";
        // line 16
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 16, $this->source); })()), "remarquesSante", [], "any", false, false, false, 16)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 16, $this->source); })()), "remarquesSante", [], "any", false, false, false, 16), "html", null, true)) : ("Aucune remarque"));
        yield "</td></tr>
        <tr><th>Date d'inscription</th><td>";
        // line 17
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 17, $this->source); })()), "dateInscription", [], "any", false, false, false, 17)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 17, $this->source); })()), "dateInscription", [], "any", false, false, false, 17), "Y-m-d"), "html", null, true)) : ("Non renseignée"));
        yield "</td></tr>
        <tr><th>Status</th><td>";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["abonne"]) || array_key_exists("abonne", $context) ? $context["abonne"] : (function () { throw new RuntimeError('Variable "abonne" does not exist.', 18, $this->source); })()), "status", [], "any", false, false, false, 18), "html", null, true);
        yield "</td></tr>
    </table>

    <div class=\"mt-3 d-flex align-items-center gap-2\">
        <a href=\"";
        // line 22
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_admin_abonne_index");
        yield "\" class=\"btn btn-secondary\">
            <i class=\"bi bi-arrow-left\"></i> Retour
    </a>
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
        return "abonne/showadmin.html.twig";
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
        return array (  145 => 22,  138 => 18,  134 => 17,  130 => 16,  126 => 15,  122 => 14,  118 => 13,  114 => 12,  110 => 11,  106 => 10,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'baseBack.html.twig' %}

{% block title %}Détail de l'abonné{% endblock %}

{% block body %}
<div class=\"container mt-4\">
    <h2>Détails de l'abonné</h2>

    <table class=\"table table-bordered mt-3\">
        <tr><th>Nom</th><td>{{ abonne.nom }}</td></tr>
        <tr><th>Prénom</th><td>{{ abonne.prenom }}</td></tr>
        <tr><th>Sexe</th><td>{{ abonne.sexe }}</td></tr>
        <tr><th>Date de naissance</th><td>{{ abonne.dateNaissance ? abonne.dateNaissance|date('Y-m-d') : 'Non renseignée' }}</td></tr>
        <tr><th>Sport</th><td>{{ abonne.sport }}</td></tr>
        <tr><th>{{ abonne.forfait ? abonne.forfait.nom : '' }}</th></tr>
        <tr><th>Remarques santé</th><td>{{ abonne.remarquesSante ?: 'Aucune remarque' }}</td></tr>
        <tr><th>Date d'inscription</th><td>{{ abonne.dateInscription ? abonne.dateInscription|date('Y-m-d') : 'Non renseignée' }}</td></tr>
        <tr><th>Status</th><td>{{ abonne.status }}</td></tr>
    </table>

    <div class=\"mt-3 d-flex align-items-center gap-2\">
        <a href=\"{{ path('app_admin_abonne_index') }}\" class=\"btn btn-secondary\">
            <i class=\"bi bi-arrow-left\"></i> Retour
    </a>
    </div>
</div>
{% endblock %}
", "abonne/showadmin.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\abonne\\showadmin.html.twig");
    }
}

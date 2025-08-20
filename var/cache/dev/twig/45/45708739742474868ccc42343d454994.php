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

/* paiement/receptionist/show.html.twig */
class __TwigTemplate_00a74993da55b3f70a1e527f5ffe82b9 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "paiement/receptionist/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "paiement/receptionist/show.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "paiement/receptionist/show.html.twig", 1);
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

        yield "Détail du paiement";
        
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
            <h4 class=\"mb-0\"><i class=\"bi bi-card-list\"></i> Détail du paiement</h4>
        </div>

        <div class=\"card-body\">
            <table class=\"table table-striped table-bordered mb-0\">
                <tbody>
                    <tr>
                        <th scope=\"row\">Date du paiement</th>
                        <td>";
        // line 17
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["paiement"]) || array_key_exists("paiement", $context) ? $context["paiement"] : (function () { throw new RuntimeError('Variable "paiement" does not exist.', 17, $this->source); })()), "datePaiement", [], "any", false, false, false, 17)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["paiement"]) || array_key_exists("paiement", $context) ? $context["paiement"] : (function () { throw new RuntimeError('Variable "paiement" does not exist.', 17, $this->source); })()), "datePaiement", [], "any", false, false, false, 17), "Y-m-d H:i:s"), "html", null, true)) : (""));
        yield "</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Montant</th>
                        <td>";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["paiement"]) || array_key_exists("paiement", $context) ? $context["paiement"] : (function () { throw new RuntimeError('Variable "paiement" does not exist.', 21, $this->source); })()), "montant", [], "any", false, false, false, 21), "html", null, true);
        yield " DT</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Méthode</th>
                        <td>";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["paiement"]) || array_key_exists("paiement", $context) ? $context["paiement"] : (function () { throw new RuntimeError('Variable "paiement" does not exist.', 25, $this->source); })()), "methode", [], "any", false, false, false, 25), "html", null, true);
        yield "</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Abonné</th>
                        <td>";
        // line 29
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["paiement"]) || array_key_exists("paiement", $context) ? $context["paiement"] : (function () { throw new RuntimeError('Variable "paiement" does not exist.', 29, $this->source); })()), "abonne", [], "any", false, false, false, 29)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["paiement"]) || array_key_exists("paiement", $context) ? $context["paiement"] : (function () { throw new RuntimeError('Variable "paiement" does not exist.', 29, $this->source); })()), "abonne", [], "any", false, false, false, 29), "nom", [], "any", false, false, false, 29), "html", null, true)) : ("Aucun"));
        yield "</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Abonnement</th>
                        <td>";
        // line 33
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["paiement"]) || array_key_exists("paiement", $context) ? $context["paiement"] : (function () { throw new RuntimeError('Variable "paiement" does not exist.', 33, $this->source); })()), "abonnement", [], "any", false, false, false, 33)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["paiement"]) || array_key_exists("paiement", $context) ? $context["paiement"] : (function () { throw new RuntimeError('Variable "paiement" does not exist.', 33, $this->source); })()), "abonnement", [], "any", false, false, false, 33), "nom", [], "any", false, false, false, 33), "html", null, true)) : ("Aucun"));
        yield "</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class=\"card-footer d-flex align-items-center gap-2\">
            <a href=\"";
        // line 40
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_paiement_index");
        yield "\" class=\"btn btn-secondary\">
                <i class=\"bi bi-arrow-left\"></i> Retour à la liste
            </a>
            <a href=\"";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_paiement_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["paiement"]) || array_key_exists("paiement", $context) ? $context["paiement"] : (function () { throw new RuntimeError('Variable "paiement" does not exist.', 43, $this->source); })()), "id", [], "any", false, false, false, 43)]), "html", null, true);
        yield "\" class=\"btn btn-warning\">
                <i class=\"bi bi-pencil-square\"></i> Modifier
            </a>
            <form method=\"post\" action=\"";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_paiement_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["paiement"]) || array_key_exists("paiement", $context) ? $context["paiement"] : (function () { throw new RuntimeError('Variable "paiement" does not exist.', 46, $this->source); })()), "id", [], "any", false, false, false, 46)]), "html", null, true);
        yield "\"
                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?');\"
                  style=\"display:inline-block;\">
                <input type=\"hidden\" name=\"_token\" value=\"";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["paiement"]) || array_key_exists("paiement", $context) ? $context["paiement"] : (function () { throw new RuntimeError('Variable "paiement" does not exist.', 49, $this->source); })()), "id", [], "any", false, false, false, 49))), "html", null, true);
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
        return "paiement/receptionist/show.html.twig";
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

{% block title %}Détail du paiement{% endblock %}

{% block body %}
<div class=\"container mt-5\">
    <div class=\"card shadow-lg border-0 rounded-3\">
        <div class=\"card-header bg-transparent text-white d-flex align-items-center\">
            <h4 class=\"mb-0\"><i class=\"bi bi-card-list\"></i> Détail du paiement</h4>
        </div>

        <div class=\"card-body\">
            <table class=\"table table-striped table-bordered mb-0\">
                <tbody>
                    <tr>
                        <th scope=\"row\">Date du paiement</th>
                        <td>{{ paiement.datePaiement ? paiement.datePaiement|date('Y-m-d H:i:s') : '' }}</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Montant</th>
                        <td>{{ paiement.montant }} DT</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Méthode</th>
                        <td>{{ paiement.methode }}</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Abonné</th>
                        <td>{{ paiement.abonne ? paiement.abonne.nom : 'Aucun' }}</td>
                    </tr>
                    <tr>
                        <th scope=\"row\">Abonnement</th>
                        <td>{{ paiement.abonnement ? paiement.abonnement.nom : 'Aucun' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class=\"card-footer d-flex align-items-center gap-2\">
            <a href=\"{{ path('receptionist_paiement_index') }}\" class=\"btn btn-secondary\">
                <i class=\"bi bi-arrow-left\"></i> Retour à la liste
            </a>
            <a href=\"{{ path('receptionist_paiement_edit', {'id': paiement.id}) }}\" class=\"btn btn-warning\">
                <i class=\"bi bi-pencil-square\"></i> Modifier
            </a>
            <form method=\"post\" action=\"{{ path('receptionist_paiement_delete', {'id': paiement.id}) }}\"
                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?');\"
                  style=\"display:inline-block;\">
                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete' ~ paiement.id) }}\">
                <button class=\"btn btn-danger\">
                    <i class=\"bi bi-trash\"></i> Supprimer
                </button>
            </form>
        </div>
    </div>
</div>
{% endblock %}
", "paiement/receptionist/show.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\paiement\\receptionist\\show.html.twig");
    }
}

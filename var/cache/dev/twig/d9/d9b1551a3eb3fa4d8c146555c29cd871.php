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

/* abonnement/receptionist/index.html.twig */
class __TwigTemplate_70018a8e355afa50a29629b7143d525c extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "abonnement/receptionist/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "abonnement/receptionist/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "abonnement/receptionist/index.html.twig", 1);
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

        yield "Gestion des Abonnements";
        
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
    ";
        // line 8
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 8, $this->source); })()), "flashes", [], "any", false, false, false, 8));
        foreach ($context['_seq'] as $context["label"] => $context["messages"]) {
            // line 9
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 10
                yield "            <div class=\"alert alert-";
                yield ((($context["label"] == "error")) ? ("danger") : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["label"], "html", null, true)));
                yield " alert-dismissible fade show\" role=\"alert\">
                ";
                // line 11
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                yield "
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 15
            yield "    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 16
        yield "    <div class=\"card shadow-lg border-0 rounded-3\">
        <div class=\"card-header bg-transparent d-flex justify-content-between align-items-center\">
            <h4 class=\"mb-0\"><i class=\"bi bi-card-list\"></i> Liste des Abonnements</h4>
            <a href=\"";
        // line 19
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonnement_new");
        yield "\" class=\"btn btn-success\">
                <i class=\"bi bi-plus-circle\"></i> Créer un nouvel abonnement
            </a>
        </div>

        <div class=\"card-body p-0\">
            <table class=\"table table-hover table-bordered align-middle mb-0\">
                <thead class=\"table-dark\">
                    <tr>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Durée (jours)</th>
                        <th>Description</th>
                        <th>Abonné</th>
                        <th>Jours restants</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                ";
        // line 38
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["abonnements"]) || array_key_exists("abonnements", $context) ? $context["abonnements"] : (function () { throw new RuntimeError('Variable "abonnements" does not exist.', 38, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["abonnement"]) {
            // line 39
            yield "                    <tr>
                        <td>";
            // line 40
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "nom", [], "any", false, false, false, 40), "html", null, true);
            yield "</td>
                        <td>";
            // line 41
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "prix", [], "any", false, false, false, 41), "html", null, true);
            yield " DT</td>
                        <td>";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "dureeJours", [], "any", false, false, false, 42), "html", null, true);
            yield "</td>
                        <td>";
            // line 43
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "description", [], "any", false, false, false, 43)), "truncate", [50], "method", false, false, false, 43), "html", null, true);
            yield "</td>
                        <td>
                            ";
            // line 45
            if ( !(null === CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "abonne", [], "any", false, false, false, 45))) {
                // line 46
                yield "                                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "abonne", [], "any", false, false, false, 46), "nom", [], "any", false, false, false, 46), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "abonne", [], "any", false, false, false, 46), "prenom", [], "any", false, false, false, 46), "html", null, true);
                yield "
                            ";
            } else {
                // line 48
                yield "                                <em>Aucun abonné</em>
                            ";
            }
            // line 50
            yield "                        </td>
                        <td>
                            ";
            // line 52
            $context["dateFin"] = $this->extensions['Twig\Extension\CoreExtension']->modifyDate(CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "createdAt", [], "any", false, false, false, 52), (("+" . CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "dureeJours", [], "any", false, false, false, 52)) . " days"));
            // line 53
            yield "                            ";
            $context["joursRestants"] = (int) floor((($this->extensions['Twig\Extension\CoreExtension']->formatDate((isset($context["dateFin"]) || array_key_exists("dateFin", $context) ? $context["dateFin"] : (function () { throw new RuntimeError('Variable "dateFin" does not exist.', 53, $this->source); })()), "U") - $this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "U")) / 86400));
            // line 54
            yield "                            ";
            if (((isset($context["joursRestants"]) || array_key_exists("joursRestants", $context) ? $context["joursRestants"] : (function () { throw new RuntimeError('Variable "joursRestants" does not exist.', 54, $this->source); })()) >= 0)) {
                // line 55
                yield "                                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["joursRestants"]) || array_key_exists("joursRestants", $context) ? $context["joursRestants"] : (function () { throw new RuntimeError('Variable "joursRestants" does not exist.', 55, $this->source); })()), "html", null, true);
                yield " jour(s)
                            ";
            } else {
                // line 57
                yield "                                Expiré
                            ";
            }
            // line 59
            yield "                        </td>
                        <td class=\"d-flex gap-1\">
                            <a href=\"";
            // line 61
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonnement_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "id", [], "any", false, false, false, 61)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-info\" title=\"Voir\">
                                <i class=\"bi bi-eye\"></i>
                            </a>
                            <a href=\"";
            // line 64
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonnement_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "id", [], "any", false, false, false, 64)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-warning\" title=\"Modifier\">
                                <i class=\"bi bi-pencil-square\"></i>
                            </a>
                            <form method=\"post\"
                                  action=\"";
            // line 68
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_abonnement_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "id", [], "any", false, false, false, 68)]), "html", null, true);
            yield "\"
                                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer cet abonnement ?');\"
                                  style=\"display:inline-block;\">
                                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 71
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, $context["abonnement"], "id", [], "any", false, false, false, 71))), "html", null, true);
            yield "\">
                                <button class=\"btn btn-sm btn-danger\" title=\"Supprimer\">
                                    <i class=\"bi bi-trash\"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                ";
            $context['_iterated'] = true;
        }
        // line 78
        if (!$context['_iterated']) {
            // line 79
            yield "                    <tr>
                        <td colspan=\"7\" class=\"text-center text-muted\">Aucun abonnement trouvé.</td>
                    </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['abonnement'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 83
        yield "                </tbody>
            </table>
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
        return "abonnement/receptionist/index.html.twig";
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
        return array (  268 => 83,  259 => 79,  257 => 78,  245 => 71,  239 => 68,  232 => 64,  226 => 61,  222 => 59,  218 => 57,  212 => 55,  209 => 54,  206 => 53,  204 => 52,  200 => 50,  196 => 48,  188 => 46,  186 => 45,  181 => 43,  177 => 42,  173 => 41,  169 => 40,  166 => 39,  161 => 38,  139 => 19,  134 => 16,  128 => 15,  118 => 11,  113 => 10,  108 => 9,  103 => 8,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Gestion des Abonnements{% endblock %}

{% block body %}
<div class=\"container mt-4\">
    {# Affichage des messages flash #}
    {% for label, messages in app.flashes %}
        {% for message in messages %}
            <div class=\"alert alert-{{ label == 'error' ? 'danger' : label }} alert-dismissible fade show\" role=\"alert\">
                {{ message }}
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
            </div>
        {% endfor %}
    {% endfor %}
    <div class=\"card shadow-lg border-0 rounded-3\">
        <div class=\"card-header bg-transparent d-flex justify-content-between align-items-center\">
            <h4 class=\"mb-0\"><i class=\"bi bi-card-list\"></i> Liste des Abonnements</h4>
            <a href=\"{{ path('receptionist_abonnement_new') }}\" class=\"btn btn-success\">
                <i class=\"bi bi-plus-circle\"></i> Créer un nouvel abonnement
            </a>
        </div>

        <div class=\"card-body p-0\">
            <table class=\"table table-hover table-bordered align-middle mb-0\">
                <thead class=\"table-dark\">
                    <tr>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Durée (jours)</th>
                        <th>Description</th>
                        <th>Abonné</th>
                        <th>Jours restants</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                {% for abonnement in abonnements %}
                    <tr>
                        <td>{{ abonnement.nom }}</td>
                        <td>{{ abonnement.prix }} DT</td>
                        <td>{{ abonnement.dureeJours }}</td>
                        <td>{{ abonnement.description|u.truncate(50) }}</td>
                        <td>
                            {% if abonnement.abonne is not null %}
                                {{ abonnement.abonne.nom }} {{ abonnement.abonne.prenom }}
                            {% else %}
                                <em>Aucun abonné</em>
                            {% endif %}
                        </td>
                        <td>
                            {% set dateFin = abonnement.createdAt|date_modify('+' ~ abonnement.dureeJours ~ ' days') %}
                            {% set joursRestants = (dateFin|date('U') - \"now\"|date('U')) // 86400 %}
                            {% if joursRestants >= 0 %}
                                {{ joursRestants }} jour(s)
                            {% else %}
                                Expiré
                            {% endif %}
                        </td>
                        <td class=\"d-flex gap-1\">
                            <a href=\"{{ path('receptionist_abonnement_show', {'id': abonnement.id}) }}\" class=\"btn btn-sm btn-info\" title=\"Voir\">
                                <i class=\"bi bi-eye\"></i>
                            </a>
                            <a href=\"{{ path('receptionist_abonnement_edit', {'id': abonnement.id}) }}\" class=\"btn btn-sm btn-warning\" title=\"Modifier\">
                                <i class=\"bi bi-pencil-square\"></i>
                            </a>
                            <form method=\"post\"
                                  action=\"{{ path('receptionist_abonnement_delete', {'id': abonnement.id}) }}\"
                                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer cet abonnement ?');\"
                                  style=\"display:inline-block;\">
                                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete' ~ abonnement.id) }}\">
                                <button class=\"btn btn-sm btn-danger\" title=\"Supprimer\">
                                    <i class=\"bi bi-trash\"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                {% else %}
                    <tr>
                        <td colspan=\"7\" class=\"text-center text-muted\">Aucun abonnement trouvé.</td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
</div>
{% endblock %}", "abonnement/receptionist/index.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\abonnement\\receptionist\\index.html.twig");
    }
}

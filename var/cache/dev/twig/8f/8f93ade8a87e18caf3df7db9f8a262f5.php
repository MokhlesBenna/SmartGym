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

/* paiement/receptionist/index.html.twig */
class __TwigTemplate_5a0516e6512e14c13e0e420d9c798602 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "paiement/receptionist/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "paiement/receptionist/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "paiement/receptionist/index.html.twig", 1);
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

        yield "Gestion des Paiements";
        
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
        // line 9
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 9, $this->source); })()), "flashes", [], "any", false, false, false, 9));
        foreach ($context['_seq'] as $context["label"] => $context["messages"]) {
            // line 10
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 11
                yield "            <div class=\"alert alert-";
                yield ((($context["label"] == "error")) ? ("danger") : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["label"], "html", null, true)));
                yield " alert-dismissible fade show\" role=\"alert\">
                ";
                // line 12
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                yield "
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Close\"></button>
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 16
            yield "    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 17
        yield "
    <div class=\"card shadow-lg border-0 rounded-3\">
        <div class=\"card-header bg-transparent d-flex justify-content-between align-items-center\">
            <h4 class=\"mb-0\"><i class=\"bi bi-currency-dollar\"></i> Liste des Paiements</h4>
            <a href=\"";
        // line 21
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_paiement_new");
        yield "\" class=\"btn btn-success\">
                <i class=\"bi bi-plus-circle\"></i> Créer un nouveau paiement
            </a>
        </div>

        <div class=\"card-body p-0\">
            <table class=\"table table-hover table-bordered align-middle mb-0\">
                <thead class=\"table-dark\">
                    <tr>
                        <th>Date de Paiement</th>
                        <th>Montant</th>
                        <th>Méthode de paiement</th>
                        <th>Abonné</th>
                        <th>Abonnement</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                ";
        // line 39
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["paiements"]) || array_key_exists("paiements", $context) ? $context["paiements"] : (function () { throw new RuntimeError('Variable "paiements" does not exist.', 39, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["paiement"]) {
            // line 40
            yield "                    <tr>
                        <td>";
            // line 41
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "datePaiement", [], "any", false, false, false, 41)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "datePaiement", [], "any", false, false, false, 41), "Y-m-d H:i:s"), "html", null, true)) : ("—"));
            yield "</td>
                        <td>";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "montant", [], "any", false, false, false, 42), "html", null, true);
            yield " DT</td>
                        <td><span class=\"badge bg-info text-dark\">";
            // line 43
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "methode", [], "any", false, false, false, 43), "html", null, true);
            yield "</span></td>
                        <td>
                            ";
            // line 45
            if (CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "abonne", [], "any", false, false, false, 45)) {
                // line 46
                yield "                                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "abonne", [], "any", false, false, false, 46), "nom", [], "any", false, false, false, 46), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "abonne", [], "any", false, false, false, 46), "prenom", [], "any", false, false, false, 46), "html", null, true);
                yield "
                            ";
            } else {
                // line 48
                yield "                                <em>—</em>
                            ";
            }
            // line 50
            yield "                        </td>
                        <td>
                            ";
            // line 52
            if (CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "abonnement", [], "any", false, false, false, 52)) {
                // line 53
                yield "                                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "abonnement", [], "any", false, false, false, 53), "nom", [], "any", false, false, false, 53), "html", null, true);
                yield "
                            ";
            } else {
                // line 55
                yield "                                <em>—</em>
                            ";
            }
            // line 57
            yield "                        </td>
                        <td class=\"d-flex gap-1\">
                            <a href=\"";
            // line 59
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_paiement_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "id", [], "any", false, false, false, 59)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-info\" title=\"Voir\">
                                <i class=\"bi bi-eye\"></i>
                            </a>
                            <a href=\"";
            // line 62
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_paiement_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "id", [], "any", false, false, false, 62)]), "html", null, true);
            yield "\" class=\"btn btn-sm btn-warning\" title=\"Modifier\">
                                <i class=\"bi bi-pencil-square\"></i>
                            </a>
                            <form method=\"post\"
                                  action=\"";
            // line 66
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("receptionist_paiement_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "id", [], "any", false, false, false, 66)]), "html", null, true);
            yield "\"
                                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?');\"
                                  style=\"display:inline-block;\">
                                <input type=\"hidden\" name=\"_token\" value=\"";
            // line 69
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, $context["paiement"], "id", [], "any", false, false, false, 69))), "html", null, true);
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
        // line 76
        if (!$context['_iterated']) {
            // line 77
            yield "                    <tr>
                        <td colspan=\"6\" class=\"text-center text-muted\">Aucun paiement trouvé.</td>
                    </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['paiement'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 81
        yield "                </tbody>
            </table>
        </div>
    </div>
</div>

";
        // line 88
        yield "<script>
    window.addEventListener('DOMContentLoaded', (event) => {
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(alert => {
            setTimeout(() => {
                // Bootstrap 5 recommande d'utiliser la méthode hide()
                let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }, 1000);
        });
    });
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
        return "paiement/receptionist/index.html.twig";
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
        return array (  267 => 88,  259 => 81,  250 => 77,  248 => 76,  236 => 69,  230 => 66,  223 => 62,  217 => 59,  213 => 57,  209 => 55,  203 => 53,  201 => 52,  197 => 50,  193 => 48,  185 => 46,  183 => 45,  178 => 43,  174 => 42,  170 => 41,  167 => 40,  162 => 39,  141 => 21,  135 => 17,  129 => 16,  119 => 12,  114 => 11,  109 => 10,  104 => 9,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Gestion des Paiements{% endblock %}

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
            <h4 class=\"mb-0\"><i class=\"bi bi-currency-dollar\"></i> Liste des Paiements</h4>
            <a href=\"{{ path('receptionist_paiement_new') }}\" class=\"btn btn-success\">
                <i class=\"bi bi-plus-circle\"></i> Créer un nouveau paiement
            </a>
        </div>

        <div class=\"card-body p-0\">
            <table class=\"table table-hover table-bordered align-middle mb-0\">
                <thead class=\"table-dark\">
                    <tr>
                        <th>Date de Paiement</th>
                        <th>Montant</th>
                        <th>Méthode de paiement</th>
                        <th>Abonné</th>
                        <th>Abonnement</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                {% for paiement in paiements %}
                    <tr>
                        <td>{{ paiement.datePaiement ? paiement.datePaiement|date('Y-m-d H:i:s') : '—' }}</td>
                        <td>{{ paiement.montant }} DT</td>
                        <td><span class=\"badge bg-info text-dark\">{{ paiement.methode }}</span></td>
                        <td>
                            {% if paiement.abonne %}
                                {{ paiement.abonne.nom }} {{ paiement.abonne.prenom }}
                            {% else %}
                                <em>—</em>
                            {% endif %}
                        </td>
                        <td>
                            {% if paiement.abonnement %}
                                {{ paiement.abonnement.nom }}
                            {% else %}
                                <em>—</em>
                            {% endif %}
                        </td>
                        <td class=\"d-flex gap-1\">
                            <a href=\"{{ path('receptionist_paiement_show', {'id': paiement.id}) }}\" class=\"btn btn-sm btn-info\" title=\"Voir\">
                                <i class=\"bi bi-eye\"></i>
                            </a>
                            <a href=\"{{ path('receptionist_paiement_edit', {'id': paiement.id}) }}\" class=\"btn btn-sm btn-warning\" title=\"Modifier\">
                                <i class=\"bi bi-pencil-square\"></i>
                            </a>
                            <form method=\"post\"
                                  action=\"{{ path('receptionist_paiement_delete', {'id': paiement.id}) }}\"
                                  onsubmit=\"return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?');\"
                                  style=\"display:inline-block;\">
                                <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete' ~ paiement.id) }}\">
                                <button class=\"btn btn-sm btn-danger\" title=\"Supprimer\">
                                    <i class=\"bi bi-trash\"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                {% else %}
                    <tr>
                        <td colspan=\"6\" class=\"text-center text-muted\">Aucun paiement trouvé.</td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
</div>

{# Script pour auto-fermer les alertes au bout de 5 secondes #}
<script>
    window.addEventListener('DOMContentLoaded', (event) => {
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(alert => {
            setTimeout(() => {
                // Bootstrap 5 recommande d'utiliser la méthode hide()
                let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            }, 1000);
        });
    });
</script>
{% endblock %}
", "paiement/receptionist/index.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\paiement\\receptionist\\index.html.twig");
    }
}

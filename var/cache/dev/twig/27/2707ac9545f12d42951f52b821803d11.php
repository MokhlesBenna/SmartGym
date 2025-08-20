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

/* receptionist/index.html.twig */
class __TwigTemplate_a5f8121c78a8c93da734b8e8d52ca6c5 extends Template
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
            'javascripts' => [$this, 'block_javascripts'],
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "receptionist/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "receptionist/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "receptionist/index.html.twig", 1);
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

        yield "Accueil - Réceptionniste";
        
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
        yield "<div class=\"container-fluid pt-4 px-4\">
    <div class=\"row g-4\">
    ";
        // line 8
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["alertAbonnements"]) || array_key_exists("alertAbonnements", $context) ? $context["alertAbonnements"] : (function () { throw new RuntimeError('Variable "alertAbonnements" does not exist.', 8, $this->source); })())) > 0)) {
            // line 9
            yield "    <div class=\"alert alert-warning\">
        <strong>Attention !</strong> Les abonnements suivants expirent dans moins de 5 jours :
        <ul>
            ";
            // line 12
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["alertAbonnements"]) || array_key_exists("alertAbonnements", $context) ? $context["alertAbonnements"] : (function () { throw new RuntimeError('Variable "alertAbonnements" does not exist.', 12, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["ab"]) {
                // line 13
                yield "                <li>
                    ";
                // line 14
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ab"], "nom", [], "any", false, false, false, 14), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ab"], "prenom", [], "any", false, false, false, 14), "html", null, true);
                yield " (";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ab"], "joursRestants", [], "any", false, false, false, 14), "html", null, true);
                yield " jour(s) restant(s))
                </li>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['ab'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 17
            yield "        </ul>
    </div>
";
        }
        // line 20
        yield "        <!-- Abonnés -->
        <div class=\"col-md-4\">
            <div class=\"card shadow-sm border-primary h-100\">
                <div class=\"card-body\">
                    <h5 class=\"card-title text-primary\"><i class=\"bi bi-people-fill me-2\"></i>Abonnés</h5>
                    <ul class=\"list-unstyled mb-3\">
                        <li><strong>Total :</strong> ";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalAbonnes"]) || array_key_exists("totalAbonnes", $context) ? $context["totalAbonnes"] : (function () { throw new RuntimeError('Variable "totalAbonnes" does not exist.', 26, $this->source); })()), "html", null, true);
        yield "</li>
                        <li class=\"text-success\">Actifs : ";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["abonnesActifs"]) || array_key_exists("abonnesActifs", $context) ? $context["abonnesActifs"] : (function () { throw new RuntimeError('Variable "abonnesActifs" does not exist.', 27, $this->source); })()), "html", null, true);
        yield "</li>
                        <li class=\"text-danger\">Inactifs : ";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["abonnesInactifs"]) || array_key_exists("abonnesInactifs", $context) ? $context["abonnesInactifs"] : (function () { throw new RuntimeError('Variable "abonnesInactifs" does not exist.', 28, $this->source); })()), "html", null, true);
        yield "</li>
                    </ul>
                    <canvas id=\"abonnesChart\" height=\"100\"></canvas>
                </div>
            </div>
        </div>
        <!-- Abonnements -->
        <div class=\"col-md-4\">
            <div class=\"card shadow-sm border-success h-100\">
                <div class=\"card-body\">
                    <h5 class=\"card-title text-success\"><i class=\"bi bi-card-checklist me-2\"></i>Abonnements</h5>
                    <ul class=\"list-unstyled mb-3\">
                        <li><strong>Total :</strong> ";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalAbonnements"]) || array_key_exists("totalAbonnements", $context) ? $context["totalAbonnements"] : (function () { throw new RuntimeError('Variable "totalAbonnements" does not exist.', 40, $this->source); })()), "html", null, true);
        yield "</li>
                    </ul>
                    <canvas id=\"abonnementsChart\" height=\"100\"></canvas>
                </div>
            </div>
        </div>
        <!-- Paiements -->
        <div class=\"col-md-4\">
            <div class=\"card shadow-sm border-danger h-100\">
                <div class=\"card-body\">
                    <h5 class=\"card-title text-danger\"><i class=\"bi bi-cash-coin me-2\"></i>Paiements</h5>
                    <ul class=\"list-unstyled mb-3\">
                        <li><strong>Total paiements :</strong> ";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalPaiements"]) || array_key_exists("totalPaiements", $context) ? $context["totalPaiements"] : (function () { throw new RuntimeError('Variable "totalPaiements" does not exist.', 52, $this->source); })()), "html", null, true);
        yield "</li>
                        <li><strong>Revenu total :</strong> ";
        // line 53
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["revenuTotal"]) || array_key_exists("revenuTotal", $context) ? $context["revenuTotal"] : (function () { throw new RuntimeError('Variable "revenuTotal" does not exist.', 53, $this->source); })()), 2, ".", " "), "html", null, true);
        yield " DT</li>
                    </ul>
                    <canvas id=\"paiementsChart\" height=\"100\"></canvas>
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

    // line 63
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 64
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
<script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
<script>
    // Abonnés Chart
    new Chart(document.getElementById('abonnesChart'), {
        type: 'doughnut',
        data: {
            labels: ['Actifs', 'Inactifs'],
            datasets: [{
                data: [";
        // line 73
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["abonnesActifs"]) || array_key_exists("abonnesActifs", $context) ? $context["abonnesActifs"] : (function () { throw new RuntimeError('Variable "abonnesActifs" does not exist.', 73, $this->source); })()), "html", null, true);
        yield ", ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["abonnesInactifs"]) || array_key_exists("abonnesInactifs", $context) ? $context["abonnesInactifs"] : (function () { throw new RuntimeError('Variable "abonnesInactifs" does not exist.', 73, $this->source); })()), "html", null, true);
        yield "],
                backgroundColor: ['#198754', '#dc3545'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {legend: {position: 'bottom'}}
        }
    });

    // Abonnements Chart
    new Chart(document.getElementById('abonnementsChart'), {
        type: 'bar',
        data: {
            labels: ['Total Abonnements'],
            datasets: [{
                label: 'Abonnements',
                data: [";
        // line 93
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalAbonnements"]) || array_key_exists("totalAbonnements", $context) ? $context["totalAbonnements"] : (function () { throw new RuntimeError('Variable "totalAbonnements" does not exist.', 93, $this->source); })()), "html", null, true);
        yield "],
                backgroundColor: '#198754',
                borderRadius: 10,
                maxBarThickness: 40
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {legend: {display: false}},
            scales: {
                x: {grid: {display: false}, beginAtZero: true},
                y: {grid: {display: false}}
            }
        }
    });

    // Paiements Chart
    new Chart(document.getElementById('paiementsChart'), {
        type: 'line',
        data: {
            labels: ['Paiements', 'Revenu'],
            datasets: [{
                label: 'Montant',
                data: [";
        // line 117
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalPaiements"]) || array_key_exists("totalPaiements", $context) ? $context["totalPaiements"] : (function () { throw new RuntimeError('Variable "totalPaiements" does not exist.', 117, $this->source); })()), "html", null, true);
        yield ", ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["revenuTotal"]) || array_key_exists("revenuTotal", $context) ? $context["revenuTotal"] : (function () { throw new RuntimeError('Variable "revenuTotal" does not exist.', 117, $this->source); })()), 2, ".", ""), "html", null, true);
        yield "],
                fill: true,
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220,53,69,0.1)',
                pointBackgroundColor: '#198754',
                pointBorderColor: '#dc3545',
                tension: 0.4,
                pointRadius: 6,
                pointHoverRadius: 9
            }]
        },
        options: {
            responsive: true,
            plugins: {legend: {display: false}},
            scales: {
                x: {grid: {display: false}},
                y: {grid: {color: '#f0f0f0'}, beginAtZero: true}
            }
        }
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
        return "receptionist/index.html.twig";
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
        return array (  284 => 117,  257 => 93,  232 => 73,  220 => 64,  207 => 63,  187 => 53,  183 => 52,  168 => 40,  153 => 28,  149 => 27,  145 => 26,  137 => 20,  132 => 17,  119 => 14,  116 => 13,  112 => 12,  107 => 9,  105 => 8,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Accueil - Réceptionniste{% endblock %}

{% block body %}
<div class=\"container-fluid pt-4 px-4\">
    <div class=\"row g-4\">
    {% if alertAbonnements|length > 0 %}
    <div class=\"alert alert-warning\">
        <strong>Attention !</strong> Les abonnements suivants expirent dans moins de 5 jours :
        <ul>
            {% for ab in alertAbonnements %}
                <li>
                    {{ ab.nom }} {{ ab.prenom }} ({{ ab.joursRestants }} jour(s) restant(s))
                </li>
            {% endfor %}
        </ul>
    </div>
{% endif %}
        <!-- Abonnés -->
        <div class=\"col-md-4\">
            <div class=\"card shadow-sm border-primary h-100\">
                <div class=\"card-body\">
                    <h5 class=\"card-title text-primary\"><i class=\"bi bi-people-fill me-2\"></i>Abonnés</h5>
                    <ul class=\"list-unstyled mb-3\">
                        <li><strong>Total :</strong> {{ totalAbonnes }}</li>
                        <li class=\"text-success\">Actifs : {{ abonnesActifs }}</li>
                        <li class=\"text-danger\">Inactifs : {{ abonnesInactifs }}</li>
                    </ul>
                    <canvas id=\"abonnesChart\" height=\"100\"></canvas>
                </div>
            </div>
        </div>
        <!-- Abonnements -->
        <div class=\"col-md-4\">
            <div class=\"card shadow-sm border-success h-100\">
                <div class=\"card-body\">
                    <h5 class=\"card-title text-success\"><i class=\"bi bi-card-checklist me-2\"></i>Abonnements</h5>
                    <ul class=\"list-unstyled mb-3\">
                        <li><strong>Total :</strong> {{ totalAbonnements }}</li>
                    </ul>
                    <canvas id=\"abonnementsChart\" height=\"100\"></canvas>
                </div>
            </div>
        </div>
        <!-- Paiements -->
        <div class=\"col-md-4\">
            <div class=\"card shadow-sm border-danger h-100\">
                <div class=\"card-body\">
                    <h5 class=\"card-title text-danger\"><i class=\"bi bi-cash-coin me-2\"></i>Paiements</h5>
                    <ul class=\"list-unstyled mb-3\">
                        <li><strong>Total paiements :</strong> {{ totalPaiements }}</li>
                        <li><strong>Revenu total :</strong> {{ revenuTotal|number_format(2, '.', ' ') }} DT</li>
                    </ul>
                    <canvas id=\"paiementsChart\" height=\"100\"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}

{% block javascripts %}
{{ parent() }}
<script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
<script>
    // Abonnés Chart
    new Chart(document.getElementById('abonnesChart'), {
        type: 'doughnut',
        data: {
            labels: ['Actifs', 'Inactifs'],
            datasets: [{
                data: [{{ abonnesActifs }}, {{ abonnesInactifs }}],
                backgroundColor: ['#198754', '#dc3545'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {legend: {position: 'bottom'}}
        }
    });

    // Abonnements Chart
    new Chart(document.getElementById('abonnementsChart'), {
        type: 'bar',
        data: {
            labels: ['Total Abonnements'],
            datasets: [{
                label: 'Abonnements',
                data: [{{ totalAbonnements }}],
                backgroundColor: '#198754',
                borderRadius: 10,
                maxBarThickness: 40
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {legend: {display: false}},
            scales: {
                x: {grid: {display: false}, beginAtZero: true},
                y: {grid: {display: false}}
            }
        }
    });

    // Paiements Chart
    new Chart(document.getElementById('paiementsChart'), {
        type: 'line',
        data: {
            labels: ['Paiements', 'Revenu'],
            datasets: [{
                label: 'Montant',
                data: [{{ totalPaiements }}, {{ revenuTotal|number_format(2, '.', '') }}],
                fill: true,
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220,53,69,0.1)',
                pointBackgroundColor: '#198754',
                pointBorderColor: '#dc3545',
                tension: 0.4,
                pointRadius: 6,
                pointHoverRadius: 9
            }]
        },
        options: {
            responsive: true,
            plugins: {legend: {display: false}},
            scales: {
                x: {grid: {display: false}},
                y: {grid: {color: '#f0f0f0'}, beginAtZero: true}
            }
        }
    });
</script>
{% endblock %}", "receptionist/index.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\receptionist\\index.html.twig");
    }
}

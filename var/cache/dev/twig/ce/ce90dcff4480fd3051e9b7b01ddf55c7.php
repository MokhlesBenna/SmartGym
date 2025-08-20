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

/* admin/dashboard.html.twig */
class __TwigTemplate_b0ad7f4640d904df3e0a95d256595ae9 extends Template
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
        return "baseBack.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard.html.twig"));

        $this->parent = $this->loadTemplate("baseBack.html.twig", "admin/dashboard.html.twig", 1);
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

        yield "Tableau de Bord - Admin";
        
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
        yield "<div class=\"container-fluid py-4\" style=\"background:#f8f9fa;\">
    <h2 class=\"mb-5 fw-bold text-dark text-center\" style=\"letter-spacing:1px;\">Tableau de bord Administrateur</h2>
    <div class=\"row g-4 justify-content-center\">
        <!-- Ligne 1 -->
        <div class=\"col-12 col-md-6 d-flex\">
            <div class=\"card shadow border-0 flex-fill mb-4\">
                <div class=\"card-body\">
                    <h6 class=\"card-title text-primary fw-bold mb-3\">
                        <i class=\"bi bi-people-fill me-2\"></i>Abonnés
                    </h6>
                    <ul class=\"list-unstyled mb-3 small\">
                        <li><strong>Total :</strong> ";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalAbonnes"]) || array_key_exists("totalAbonnes", $context) ? $context["totalAbonnes"] : (function () { throw new RuntimeError('Variable "totalAbonnes" does not exist.', 17, $this->source); })()), "html", null, true);
        yield "</li>
                        <li><span class=\"text-success\">Actifs :</span> ";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["abonnesActifs"]) || array_key_exists("abonnesActifs", $context) ? $context["abonnesActifs"] : (function () { throw new RuntimeError('Variable "abonnesActifs" does not exist.', 18, $this->source); })()), "html", null, true);
        yield "</li>
                        <li><span class=\"text-danger\">Inactifs :</span> ";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["abonnesInactifs"]) || array_key_exists("abonnesInactifs", $context) ? $context["abonnesInactifs"] : (function () { throw new RuntimeError('Variable "abonnesInactifs" does not exist.', 19, $this->source); })()), "html", null, true);
        yield "</li>
                    </ul>
                    <div class=\"mx-auto\" style=\"max-width:220px;\">
                        <canvas id=\"abonnesChart\" height=\"140\"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class=\"col-12 col-md-6 d-flex\">
            <div class=\"card shadow border-0 flex-fill mb-4\">
                <div class=\"card-body\">
                    <h6 class=\"card-title text-success fw-bold mb-3\">
                        <i class=\"bi bi-card-checklist me-2\"></i>Abonnements
                    </h6>
                    <ul class=\"list-unstyled mb-3 small\">
                        <li><strong>Total :</strong> ";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalAbonnements"]) || array_key_exists("totalAbonnements", $context) ? $context["totalAbonnements"] : (function () { throw new RuntimeError('Variable "totalAbonnements" does not exist.', 34, $this->source); })()), "html", null, true);
        yield "</li>
                    </ul>
                    <div class=\"mx-auto\" style=\"max-width:220px;\">
                        <canvas id=\"abonnementsChart\" height=\"140\"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Ligne 2 -->
        <div class=\"col-12 col-md-6 d-flex\">
            <div class=\"card shadow border-0 flex-fill mb-4\">
                <div class=\"card-body\">
                    <h6 class=\"card-title text-info fw-bold mb-3\">
                        <i class=\"bi bi-box-seam me-2\"></i>Produits
                    </h6>
                    <ul class=\"list-unstyled mb-3 small\">
                        <li><strong>Total produits :</strong> ";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalProduits"]) || array_key_exists("totalProduits", $context) ? $context["totalProduits"] : (function () { throw new RuntimeError('Variable "totalProduits" does not exist.', 50, $this->source); })()), "html", null, true);
        yield "</li>
                        <li><strong>Stock total :</strong> ";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalStock"]) || array_key_exists("totalStock", $context) ? $context["totalStock"] : (function () { throw new RuntimeError('Variable "totalStock" does not exist.', 51, $this->source); })()), "html", null, true);
        yield "</li>
                    </ul>
                    <div class=\"mx-auto\" style=\"max-width:220px;\">
                        <canvas id=\"produitsChart\" height=\"140\"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class=\"col-12 col-md-6 d-flex\">
            <div class=\"card shadow border-0 flex-fill mb-4\">
                <div class=\"card-body\">
                    <h6 class=\"card-title text-warning fw-bold mb-3\">
                        <i class=\"bi bi-star me-2\"></i>Forfaits
                    </h6>
                    <ul class=\"list-unstyled mb-3 small\">
                        <li><strong>Total :</strong> ";
        // line 66
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalForfaits"]) || array_key_exists("totalForfaits", $context) ? $context["totalForfaits"] : (function () { throw new RuntimeError('Variable "totalForfaits" does not exist.', 66, $this->source); })()), "html", null, true);
        yield "</li>
                        ";
        // line 67
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["forfaitStats"]) || array_key_exists("forfaitStats", $context) ? $context["forfaitStats"] : (function () { throw new RuntimeError('Variable "forfaitStats" does not exist.', 67, $this->source); })()));
        foreach ($context['_seq'] as $context["nom"] => $context["count"]) {
            // line 68
            yield "                            <li>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["nom"], "html", null, true);
            yield " : ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["count"], "html", null, true);
            yield " abonnements</li>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['nom'], $context['count'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 70
        yield "                    </ul>
                    <div class=\"mx-auto\" style=\"max-width:220px;\">
                        <canvas id=\"forfaitsChart\" height=\"140\"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Ligne 3 -->
        <div class=\"col-12 d-flex justify-content-center\">
            <div class=\"card shadow border-0 flex-fill mb-4\" style=\"max-width:700px; width:100%;\">
                <div class=\"card-body\">
                    <h6 class=\"card-title text-danger fw-bold mb-3 text-center\">
                        <i class=\"bi bi-cash-coin me-2\"></i>Paiements
                    </h6>
                    <ul class=\"list-unstyled mb-3 small text-center\">
                        <li><strong>Total paiements :</strong> ";
        // line 85
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalPaiements"]) || array_key_exists("totalPaiements", $context) ? $context["totalPaiements"] : (function () { throw new RuntimeError('Variable "totalPaiements" does not exist.', 85, $this->source); })()), "html", null, true);
        yield "</li>
                        <li><strong>Revenu total :</strong> ";
        // line 86
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["revenuTotal"]) || array_key_exists("revenuTotal", $context) ? $context["revenuTotal"] : (function () { throw new RuntimeError('Variable "revenuTotal" does not exist.', 86, $this->source); })()), 2, ".", " "), "html", null, true);
        yield " DT</li>
                    </ul>
                    <div class=\"mx-auto\" style=\"max-width:400px;\">
                        <canvas id=\"paiementsChart\" height=\"180\"></canvas>
                    </div>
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

    // line 98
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

        // line 99
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css\">
    <script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
    <script>
        Chart.defaults.font.family = \"'Segoe UI', 'Roboto', 'Arial', sans-serif\";
        Chart.defaults.font.size = 15;
        Chart.defaults.plugins.legend.labels.boxWidth = 18;
        Chart.defaults.plugins.legend.labels.boxHeight = 18;

        // Abonnés Chart
        new Chart(document.getElementById('abonnesChart'), {
            type: 'doughnut',
            data: {
                labels: ['Actifs', 'Inactifs'],
                datasets: [{
                    data: [";
        // line 114
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["abonnesActifs"]) || array_key_exists("abonnesActifs", $context) ? $context["abonnesActifs"] : (function () { throw new RuntimeError('Variable "abonnesActifs" does not exist.', 114, $this->source); })()), "html", null, true);
        yield ", ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["abonnesInactifs"]) || array_key_exists("abonnesInactifs", $context) ? $context["abonnesInactifs"] : (function () { throw new RuntimeError('Variable "abonnesInactifs" does not exist.', 114, $this->source); })()), "html", null, true);
        yield "],
                    backgroundColor: ['#198754', '#dc3545'],
                    borderWidth: 3,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                cutout: '65%',
                plugins: {
                    legend: {position: 'bottom'},
                    tooltip: {enabled: true}
                }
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
        // line 137
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalAbonnements"]) || array_key_exists("totalAbonnements", $context) ? $context["totalAbonnements"] : (function () { throw new RuntimeError('Variable "totalAbonnements" does not exist.', 137, $this->source); })()), "html", null, true);
        yield "],
                    backgroundColor: '#198754',
                    borderRadius: 16,
                    maxBarThickness: 48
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

        // Produits Chart
        new Chart(document.getElementById('produitsChart'), {
            type: 'bar',
            data: {
                labels: ['Produits', 'Stock'],
                datasets: [{
                    label: 'Produits',
                    data: [";
        // line 161
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalProduits"]) || array_key_exists("totalProduits", $context) ? $context["totalProduits"] : (function () { throw new RuntimeError('Variable "totalProduits" does not exist.', 161, $this->source); })()), "html", null, true);
        yield ", 0],
                    backgroundColor: '#0dcaf0'
                },{
                    label: 'Stock',
                    data: [0, ";
        // line 165
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalStock"]) || array_key_exists("totalStock", $context) ? $context["totalStock"] : (function () { throw new RuntimeError('Variable "totalStock" does not exist.', 165, $this->source); })()), "html", null, true);
        yield "],
                    backgroundColor: '#6c757d'
                }]
            },
            options: {
                responsive: true,
                plugins: {legend: {position: 'bottom'}},
                scales: {
                    x: {stacked: true, grid: {display: false}},
                    y: {stacked: true, grid: {display: false}, beginAtZero: true}
                }
            }
        });

        // Forfaits Chart
        new Chart(document.getElementById('forfaitsChart'), {
            type: 'radar',
            data: {
                labels: [";
        // line 183
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["forfaitStats"]) || array_key_exists("forfaitStats", $context) ? $context["forfaitStats"] : (function () { throw new RuntimeError('Variable "forfaitStats" does not exist.', 183, $this->source); })()));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["nom"] => $context["count"]) {
            yield "'";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["nom"], "html", null, true);
            yield "'";
            if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 183)) {
                yield ", ";
            }
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['nom'], $context['count'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        yield "],
                datasets: [{
                    label: 'Popularité',
                    data: [";
        // line 186
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["forfaitStats"]) || array_key_exists("forfaitStats", $context) ? $context["forfaitStats"] : (function () { throw new RuntimeError('Variable "forfaitStats" does not exist.', 186, $this->source); })()));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["nom"] => $context["count"]) {
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["count"], "html", null, true);
            if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 186)) {
                yield ", ";
            }
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['nom'], $context['count'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        yield "],
                    backgroundColor: 'rgba(255,193,7,0.2)',
                    borderColor: '#ffc107',
                    pointBackgroundColor: '#fd7e14',
                    pointBorderColor: '#ffc107',
                    pointRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {position: 'top'},
                    tooltip: {enabled: true}
                },
                scales: {
                    r: {
                        angleLines: {color: '#eee'},
                        grid: {color: '#f8f9fa'},
                        pointLabels: {color: '#212529', font: {weight: 'bold'}}
                    }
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
        // line 217
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["totalPaiements"]) || array_key_exists("totalPaiements", $context) ? $context["totalPaiements"] : (function () { throw new RuntimeError('Variable "totalPaiements" does not exist.', 217, $this->source); })()), "html", null, true);
        yield ", ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["revenuTotal"]) || array_key_exists("revenuTotal", $context) ? $context["revenuTotal"] : (function () { throw new RuntimeError('Variable "revenuTotal" does not exist.', 217, $this->source); })()), 2, ".", ""), "html", null, true);
        yield "],
                    fill: true,
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220,53,69,0.1)',
                    pointBackgroundColor: '#198754',
                    pointBorderColor: '#dc3545',
                    tension: 0.4,
                    pointRadius: 8,
                    pointHoverRadius: 12
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {display: false},
                    tooltip: {enabled: true}
                },
                scales: {
                    x: {
                        grid: {display: false},
                        ticks: {color: '#6c757d', font: {weight: 'bold'}}
                    },
                    y: {
                        grid: {color: '#f0f0f0'},
                        beginAtZero: true,
                        ticks: {color: '#6c757d', font: {weight: 'bold'}}
                    }
                }
            }
        });
    </script>
    <style>
        .card {
            transition: box-shadow .2s;
            border-radius: 1.2rem;
            background: #fff;
            border: none;
            min-width: 0;
            min-height: 340px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .card:hover {
            box-shadow: 0 0 2rem #0dcaf0;
        }
        .card-title {
            font-size: 1.25rem;
            letter-spacing: .5px;
            margin-bottom: 1rem;
        }
        .card-body {
            padding: 2rem 1.5rem 1.5rem 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .container-fluid {
            min-height: 100vh;
        }
        .card ul {
            margin-bottom: 1.2rem;
            font-size: 1.1rem;
        }
        .card .mx-auto {
            margin-bottom: .5rem;
        }
        @media (max-width: 991px) {
            .card-body { padding: 1.2rem .5rem; }
            .card-title { font-size: 1.1rem; }
            .card { min-height: 280px; }
        }
        @media (max-width: 767px) {
            .card { margin-bottom: 1.5rem; min-height: 220px; }
            .row > [class^='col-'] { flex: 0 0 100%; max-width: 100%; }
            .card-body { padding: 1rem .5rem; }
            .card-title { font-size: 1rem; }
        }
        /* Paiements card centering and size */
        .row > .col-12.col-md-6.offset-md-3.d-flex,
        .row > .col-12.d-flex.justify-content-center {
            justify-content: center !important;
        }
        .card-body .mx-auto canvas#paiementsChart {
            width: 100% !important;
            max-width: 400px !important;
            margin: 0 auto;
        }
        @media (max-width: 991px) {
            .card-body .mx-auto canvas#paiementsChart {
                max-width: 100% !important;
            }
        }
    </style>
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
        return "admin/dashboard.html.twig";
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
        return array (  462 => 217,  397 => 186,  358 => 183,  337 => 165,  330 => 161,  303 => 137,  275 => 114,  256 => 99,  243 => 98,  221 => 86,  217 => 85,  200 => 70,  189 => 68,  185 => 67,  181 => 66,  163 => 51,  159 => 50,  140 => 34,  122 => 19,  118 => 18,  114 => 17,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'baseBack.html.twig' %}

{% block title %}Tableau de Bord - Admin{% endblock %}

{% block body %}
<div class=\"container-fluid py-4\" style=\"background:#f8f9fa;\">
    <h2 class=\"mb-5 fw-bold text-dark text-center\" style=\"letter-spacing:1px;\">Tableau de bord Administrateur</h2>
    <div class=\"row g-4 justify-content-center\">
        <!-- Ligne 1 -->
        <div class=\"col-12 col-md-6 d-flex\">
            <div class=\"card shadow border-0 flex-fill mb-4\">
                <div class=\"card-body\">
                    <h6 class=\"card-title text-primary fw-bold mb-3\">
                        <i class=\"bi bi-people-fill me-2\"></i>Abonnés
                    </h6>
                    <ul class=\"list-unstyled mb-3 small\">
                        <li><strong>Total :</strong> {{ totalAbonnes }}</li>
                        <li><span class=\"text-success\">Actifs :</span> {{ abonnesActifs }}</li>
                        <li><span class=\"text-danger\">Inactifs :</span> {{ abonnesInactifs }}</li>
                    </ul>
                    <div class=\"mx-auto\" style=\"max-width:220px;\">
                        <canvas id=\"abonnesChart\" height=\"140\"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class=\"col-12 col-md-6 d-flex\">
            <div class=\"card shadow border-0 flex-fill mb-4\">
                <div class=\"card-body\">
                    <h6 class=\"card-title text-success fw-bold mb-3\">
                        <i class=\"bi bi-card-checklist me-2\"></i>Abonnements
                    </h6>
                    <ul class=\"list-unstyled mb-3 small\">
                        <li><strong>Total :</strong> {{ totalAbonnements }}</li>
                    </ul>
                    <div class=\"mx-auto\" style=\"max-width:220px;\">
                        <canvas id=\"abonnementsChart\" height=\"140\"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Ligne 2 -->
        <div class=\"col-12 col-md-6 d-flex\">
            <div class=\"card shadow border-0 flex-fill mb-4\">
                <div class=\"card-body\">
                    <h6 class=\"card-title text-info fw-bold mb-3\">
                        <i class=\"bi bi-box-seam me-2\"></i>Produits
                    </h6>
                    <ul class=\"list-unstyled mb-3 small\">
                        <li><strong>Total produits :</strong> {{ totalProduits }}</li>
                        <li><strong>Stock total :</strong> {{ totalStock }}</li>
                    </ul>
                    <div class=\"mx-auto\" style=\"max-width:220px;\">
                        <canvas id=\"produitsChart\" height=\"140\"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class=\"col-12 col-md-6 d-flex\">
            <div class=\"card shadow border-0 flex-fill mb-4\">
                <div class=\"card-body\">
                    <h6 class=\"card-title text-warning fw-bold mb-3\">
                        <i class=\"bi bi-star me-2\"></i>Forfaits
                    </h6>
                    <ul class=\"list-unstyled mb-3 small\">
                        <li><strong>Total :</strong> {{ totalForfaits }}</li>
                        {% for nom, count in forfaitStats %}
                            <li>{{ nom }} : {{ count }} abonnements</li>
                        {% endfor %}
                    </ul>
                    <div class=\"mx-auto\" style=\"max-width:220px;\">
                        <canvas id=\"forfaitsChart\" height=\"140\"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Ligne 3 -->
        <div class=\"col-12 d-flex justify-content-center\">
            <div class=\"card shadow border-0 flex-fill mb-4\" style=\"max-width:700px; width:100%;\">
                <div class=\"card-body\">
                    <h6 class=\"card-title text-danger fw-bold mb-3 text-center\">
                        <i class=\"bi bi-cash-coin me-2\"></i>Paiements
                    </h6>
                    <ul class=\"list-unstyled mb-3 small text-center\">
                        <li><strong>Total paiements :</strong> {{ totalPaiements }}</li>
                        <li><strong>Revenu total :</strong> {{ revenuTotal|number_format(2, '.', ' ') }} DT</li>
                    </ul>
                    <div class=\"mx-auto\" style=\"max-width:400px;\">
                        <canvas id=\"paiementsChart\" height=\"180\"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{% endblock %}

{% block javascripts %}
    {{ parent() }}
    <link rel=\"stylesheet\" href=\"https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css\">
    <script src=\"https://cdn.jsdelivr.net/npm/chart.js\"></script>
    <script>
        Chart.defaults.font.family = \"'Segoe UI', 'Roboto', 'Arial', sans-serif\";
        Chart.defaults.font.size = 15;
        Chart.defaults.plugins.legend.labels.boxWidth = 18;
        Chart.defaults.plugins.legend.labels.boxHeight = 18;

        // Abonnés Chart
        new Chart(document.getElementById('abonnesChart'), {
            type: 'doughnut',
            data: {
                labels: ['Actifs', 'Inactifs'],
                datasets: [{
                    data: [{{ abonnesActifs }}, {{ abonnesInactifs }}],
                    backgroundColor: ['#198754', '#dc3545'],
                    borderWidth: 3,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                cutout: '65%',
                plugins: {
                    legend: {position: 'bottom'},
                    tooltip: {enabled: true}
                }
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
                    borderRadius: 16,
                    maxBarThickness: 48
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

        // Produits Chart
        new Chart(document.getElementById('produitsChart'), {
            type: 'bar',
            data: {
                labels: ['Produits', 'Stock'],
                datasets: [{
                    label: 'Produits',
                    data: [{{ totalProduits }}, 0],
                    backgroundColor: '#0dcaf0'
                },{
                    label: 'Stock',
                    data: [0, {{ totalStock }}],
                    backgroundColor: '#6c757d'
                }]
            },
            options: {
                responsive: true,
                plugins: {legend: {position: 'bottom'}},
                scales: {
                    x: {stacked: true, grid: {display: false}},
                    y: {stacked: true, grid: {display: false}, beginAtZero: true}
                }
            }
        });

        // Forfaits Chart
        new Chart(document.getElementById('forfaitsChart'), {
            type: 'radar',
            data: {
                labels: [{% for nom, count in forfaitStats %}'{{ nom }}'{% if not loop.last %}, {% endif %}{% endfor %}],
                datasets: [{
                    label: 'Popularité',
                    data: [{% for nom, count in forfaitStats %}{{ count }}{% if not loop.last %}, {% endif %}{% endfor %}],
                    backgroundColor: 'rgba(255,193,7,0.2)',
                    borderColor: '#ffc107',
                    pointBackgroundColor: '#fd7e14',
                    pointBorderColor: '#ffc107',
                    pointRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {position: 'top'},
                    tooltip: {enabled: true}
                },
                scales: {
                    r: {
                        angleLines: {color: '#eee'},
                        grid: {color: '#f8f9fa'},
                        pointLabels: {color: '#212529', font: {weight: 'bold'}}
                    }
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
                    pointRadius: 8,
                    pointHoverRadius: 12
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {display: false},
                    tooltip: {enabled: true}
                },
                scales: {
                    x: {
                        grid: {display: false},
                        ticks: {color: '#6c757d', font: {weight: 'bold'}}
                    },
                    y: {
                        grid: {color: '#f0f0f0'},
                        beginAtZero: true,
                        ticks: {color: '#6c757d', font: {weight: 'bold'}}
                    }
                }
            }
        });
    </script>
    <style>
        .card {
            transition: box-shadow .2s;
            border-radius: 1.2rem;
            background: #fff;
            border: none;
            min-width: 0;
            min-height: 340px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .card:hover {
            box-shadow: 0 0 2rem #0dcaf0;
        }
        .card-title {
            font-size: 1.25rem;
            letter-spacing: .5px;
            margin-bottom: 1rem;
        }
        .card-body {
            padding: 2rem 1.5rem 1.5rem 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .container-fluid {
            min-height: 100vh;
        }
        .card ul {
            margin-bottom: 1.2rem;
            font-size: 1.1rem;
        }
        .card .mx-auto {
            margin-bottom: .5rem;
        }
        @media (max-width: 991px) {
            .card-body { padding: 1.2rem .5rem; }
            .card-title { font-size: 1.1rem; }
            .card { min-height: 280px; }
        }
        @media (max-width: 767px) {
            .card { margin-bottom: 1.5rem; min-height: 220px; }
            .row > [class^='col-'] { flex: 0 0 100%; max-width: 100%; }
            .card-body { padding: 1rem .5rem; }
            .card-title { font-size: 1rem; }
        }
        /* Paiements card centering and size */
        .row > .col-12.col-md-6.offset-md-3.d-flex,
        .row > .col-12.d-flex.justify-content-center {
            justify-content: center !important;
        }
        .card-body .mx-auto canvas#paiementsChart {
            width: 100% !important;
            max-width: 400px !important;
            margin: 0 auto;
        }
        @media (max-width: 991px) {
            .card-body .mx-auto canvas#paiementsChart {
                max-width: 100% !important;
            }
        }
    </style>
{% endblock %}", "admin/dashboard.html.twig", "C:\\Users\\DELL\\Desktop\\SMARTGYM_SYMFONY\\templates\\admin\\dashboard.html.twig");
    }
}

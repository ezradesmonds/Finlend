"""Single source of truth for FinLend's fuzzy decision layer.

All values use the dataset's USD scale. The API returns a recommended credit
limit in USD and an annual interest rate in percent.
"""

from __future__ import annotations

import numpy as np
import skfuzzy as fuzz
from skfuzzy import control as ctrl


MAX_MONTHLY_INCOME_USD = 20_000
MAX_LIMIT_USD = 50_000


def build_fuzzy_simulation() -> ctrl.ControlSystemSimulation:
    """Create an isolated fuzzy simulation for one credit decision."""
    risiko = ctrl.Antecedent(np.arange(0, 101, 1), "risiko")
    pendapatan = ctrl.Antecedent(
        np.arange(0, MAX_MONTHLY_INCOME_USD + 1, 1), "pendapatan"
    )
    limit = ctrl.Consequent(np.arange(0, MAX_LIMIT_USD + 1, 1), "limit")
    bunga = ctrl.Consequent(np.arange(5, 26, 1), "bunga")

    risiko["rendah"] = fuzz.trimf(risiko.universe, [0, 0, 40])
    risiko["sedang"] = fuzz.trimf(risiko.universe, [20, 50, 80])
    risiko["tinggi"] = fuzz.trimf(risiko.universe, [60, 100, 100])

    pendapatan["rendah"] = fuzz.trimf(pendapatan.universe, [0, 0, 5_000])
    pendapatan["menengah"] = fuzz.trimf(
        pendapatan.universe, [3_000, 10_000, 15_000]
    )
    pendapatan["tinggi"] = fuzz.trimf(
        pendapatan.universe, [10_000, 20_000, 20_000]
    )

    limit["tolak"] = fuzz.trimf(limit.universe, [0, 0, 0])
    limit["sedikit"] = fuzz.trimf(limit.universe, [1_000, 5_000, 15_000])
    limit["sedang"] = fuzz.trimf(limit.universe, [10_000, 25_000, 35_000])
    limit["maksimal"] = fuzz.trimf(limit.universe, [30_000, 50_000, 50_000])

    bunga["rendah"] = fuzz.trimf(bunga.universe, [5, 5, 12])
    bunga["sedang"] = fuzz.trimf(bunga.universe, [10, 15, 20])
    bunga["tinggi"] = fuzz.trimf(bunga.universe, [18, 25, 25])

    rules = [
        ctrl.Rule(risiko["tinggi"] & pendapatan["rendah"], (limit["tolak"], bunga["tinggi"])),
        ctrl.Rule(risiko["tinggi"] & pendapatan["menengah"], (limit["sedikit"], bunga["tinggi"])),
        ctrl.Rule(risiko["tinggi"] & pendapatan["tinggi"], (limit["sedang"], bunga["tinggi"])),
        ctrl.Rule(risiko["sedang"] & pendapatan["rendah"], (limit["sedikit"], bunga["sedang"])),
        ctrl.Rule(risiko["sedang"] & pendapatan["menengah"], (limit["sedang"], bunga["sedang"])),
        ctrl.Rule(risiko["sedang"] & pendapatan["tinggi"], (limit["maksimal"], bunga["sedang"])),
        ctrl.Rule(risiko["rendah"] & pendapatan["rendah"], (limit["sedang"], bunga["rendah"])),
        ctrl.Rule(risiko["rendah"] & pendapatan["menengah"], (limit["maksimal"], bunga["rendah"])),
        ctrl.Rule(risiko["rendah"] & pendapatan["tinggi"], (limit["maksimal"], bunga["rendah"])),
    ]

    return ctrl.ControlSystemSimulation(ctrl.ControlSystem(rules))


def calculate_fuzzy_decision(risk_percent: float, monthly_income_usd: float) -> tuple[float, float]:
    """Return the defuzzified limit and annual interest rate."""
    simulation = build_fuzzy_simulation()
    simulation.input["risiko"] = risk_percent
    simulation.input["pendapatan"] = monthly_income_usd
    simulation.compute()
    return float(simulation.output["limit"]), float(simulation.output["bunga"])

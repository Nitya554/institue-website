import scipy.stats as stats
import numpy as np
observed = np.array([[207, 282, 241], [234, 242, 232]])
chi2, p, dof, expected = stats.chi2_contingency(observed)
print("Chi2 Statistic:", chi2)
print("p-value:", p)
print("Degrees of Freedom:", dof)
print("Expected Frequencies:\n", expected)
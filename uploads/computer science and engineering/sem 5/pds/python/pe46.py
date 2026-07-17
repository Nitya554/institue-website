import matplotlib.pyplot as plt
import pandas as pd
import numpy as np
data = { 'Age': [34, 40, 37, 30, 44, 36, 32, 26, 32, 36],
'Income': [350, 450, 169, 189, 183, 80, 166, 120, 75, 40],
'BMI': ['Normal', 'Overweight', 'Obesity', 'Underweight','Underweight', 'Normal', 'Obesity', 'Normal','Normal','Underweight'] }
df = pd.DataFrame(data)
colors = {'Normal': 'blue', 'Overweight': 'orange', 'Obesity': 'red', 'Underweight': 'green'}
df['Color'] = df['BMI'].map(colors)
plt.figure(figsize=(10, 6))
scatter = plt.scatter(df['Age'], df['Income'], c=df['Color'])
plt.xlabel('Age')
plt.ylabel('Income')
plt.title('Income vs. Age by BMI Group')
handles, labels = scatter.legend_elements(prop="colors")
plt.legend(handles, colors.keys(), title="BMI Group")
correlation = np.corrcoef(df['Age'], df['Income'])[0, 1]
plt.text(0.05, 0.95, f'Correlation: {correlation:.2f}', transform=plt.gca().transAxes, fontsize=12)
plt.grid(True)
plt.show()
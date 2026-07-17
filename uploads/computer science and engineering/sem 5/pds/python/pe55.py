import pandas as pd
import seaborn as sns
import matplotlib.pyplot as plt
from sklearn.linear_model import LinearRegression
# Sample data
df = pd.DataFrame({
    'Age': [25, 26, 25, 23, 30, 29, 23, 34, 40, 30, 51, 46],
    'Rating': [4.23, 3.24, 3.98, 2.56, 3.20, 4.6, 3.8, 3.78, 2.98, 4.80, 4.10, 3.65]
})
# Correlation
print("Correlation Matrix:\n", df.corr())
# Regression
X = df[['Age']]
y = df['Rating']
model = LinearRegression()
model.fit(X, y)
y_pred = model.predict(X)
# Plot
sns.scatterplot(x='Age', y='Rating', data=df)
plt.plot(df['Age'], y_pred, color='red')
plt.title("Age vs Rating with Regression Line")
plt.show()
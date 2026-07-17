from sklearn.datasets import load_iris, load_diabetes
from sklearn.model_selection import train_test_split
from sklearn.linear_model import LogisticRegression, LinearRegression
from sklearn.metrics import accuracy_score, mean_squared_error
iris = load_iris()
X_train, X_test, y_train, y_test = train_test_split(
    iris.data, iris.target, test_size=0.2, random_state=42
)
clf = LogisticRegression(max_iter=200)
clf.fit(X_train, y_train)
y_pred_class = clf.predict(X_test)
print("---- Classification (Iris Dataset) ----")
print("Accuracy:", accuracy_score(y_test, y_pred_class))
diabetes = load_diabetes()
X_train, X_test, y_train, y_test = train_test_split(
    diabetes.data, diabetes.target, test_size=0.2, random_state=42
)
reg = LinearRegression()
reg.fit(X_train, y_train)
y_pred_reg = reg.predict(X_test)
print("\n---- Regression (Diabetes Dataset) ----")
print("Mean Squared Error:", mean_squared_error(y_test, y_pred_reg))
print("First 5 Predictions:", y_pred_reg[:5])
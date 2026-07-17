import matplotlib.pyplot as plt
import pandas as pd
data = {'Age': [34, 40, 37, 30, 44, 36, 32, 26, 32, 36],
'Income': [350, 450, 169, 189, 183, 80, 166, 120, 75, 40],
'Sales': [123, 114, 135, 139, 117, 121, 133, 140, 133, 133] }
df = pd.DataFrame(data)
df.plot(kind='box', figsize=(10, 6))
plt.title('Box Plot of Age, Income, and Sales')
plt.ylabel('Values')
plt.show() 
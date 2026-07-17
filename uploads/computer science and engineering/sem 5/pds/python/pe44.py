import matplotlib.pyplot as plt
age = [34, 40, 37, 30, 44, 36, 32, 26, 32, 36]
income = [350, 450, 169, 189, 183, 80, 166, 120, 75, 40]
sales = [123, 114, 135, 139, 117, 121, 133, 140, 133, 133]
employees = ['E001', 'E002', 'E003', 'E004', 'E005','E006','E007','E008','E009','E010']
fig, (ax1, ax2, ax3) = plt.subplots(1, 3, figsize=(18, 6))
ax1.bar(employees, age, color='skyblue')
ax1.set_title('Age of Employees')
ax1.set_ylabel('Age')
ax2.bar(employees, income, color='salmon')
ax2.set_title('Income of Employees')
ax2.set_ylabel('Income ($)')
ax3.bar(employees, sales, color='lightgreen')
ax3.set_title('Sales Per Employee')
ax3.set_ylabel('Sales')
fig.suptitle('Comparison of Age, Income, and Sales', fontsize=16)
plt.tight_layout()
plt.show()
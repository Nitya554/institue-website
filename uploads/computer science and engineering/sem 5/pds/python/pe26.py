import pandas as pd
data = {
    'Emp.NO': [1, 2, 3, 4, 5, 6],
    'Name': ['James', 'Robert', 'Vikas', 'Shelina', 'John', 'Radhika'],
    'Designation': ['Sr. Manager', 'Sr. Engineer', 'Developer', 'Programmer', 'Manager', 'Programmer'],
    'Salary/month': [200000, 30000, 50000, 90000, None, None]
}
table1 = pd.DataFrame(data)
greatersalary=table1[table1['Salary/month'] > 100000]
sortdata= table1.sort_values(by=['Name', 'Salary/month'], ascending=[False, True])
print("Rows with Salary > 100000:")
print(greatersalary)
print("Sorted DataFrame by Name (desc) and Salary (asc):")
print(sortdata) 
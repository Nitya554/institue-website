import pandas as pd
data1=[10,20,30,40,50,60,70,80]
series1=pd.Series(data1)
data2=[1,2,3,4,5,6,7,8]
series2=pd.Series(data2)
add=series1+series2
print("addition:",add)
sub=series1-series2
print("subtraction:",sub)
mul=series1*series2
print("multiplication:",mul)
div=series1/series2
print("division:",div)
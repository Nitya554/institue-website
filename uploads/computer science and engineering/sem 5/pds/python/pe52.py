from sklearn.datasets import load_digits 
digits=load_digits() 
x,y=digits.data,digits.target 
from sklearn.svm import SVC 
from sklearn.model_selection import cross_val_score 
%timeit single_core=cross_val_score(SVC(),x,y,cv=20,n_jobs=1) 
%timeit multi_core=cross_val_score(SVC(),x,y,cv=20,n_jobs=1)
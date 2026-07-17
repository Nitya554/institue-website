#include <stdio.h> 
int fact_iteration(int); 
int fact_recursion(int); 
 
int i,N,fact1,fact2,fact=1; 
int main() 
{
	printf("Enter a non-negetive integer for N:");
	scanf("%d",&N);
	fact1=fact_iteration(N); 
	printf("Factorial Of %d using iteration:%d \n",N,fact1); 
	fact2=fact_recursion(N); 
	printf("Factorial Of %d using Recursion:%d ",N,fact2); 
} 
int fact_iteration(int N) 
{ 
	for(i=1;i<=N;i++) 
	fact=fact*i; 
	return fact; 
} 
 
int fact_recursion(int N) 
{ 
	int fact; 
	if(N==0 || N==1) 
	return 1; 
	else  
	fact=N*fact_recursion(N-1); 
	return fact; 
} 

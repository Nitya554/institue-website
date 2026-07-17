//practical-17 Implementation of matrix chain multiplication using dynamic programming.
//230450131006,Bhagat Mehjabin
#include<stdio.h>
#include<limits.h>
int s[20][20];
int MatrixChainMultiplication(int p[], int n)
{
	int m[n][n];
	int i, j, k, L, q;
	for (i=1; i<n; i++)
	m[i][i] = 0;
	for (L=2; L<n; L++)
	{
		for (i=1; i<n-L+1; i++)
		{
			j = i+L-1;
			m[i][j] =999; //assigning to maximum value
			for (k=i; k<=j-1; k++)
			{
				q = m[i][k] + m[k+1][j] + p[i-1]*p[k]*p[j];
				if (q < m[i][j])
				{
				m[i][j]=q;
				s[i][j]=k;
				}
			}
		}
	}
	return m[1][n-1];
}
void PRINT_OPTIMAL_PARENS (int s[20][20], int i, int j)
{
	if (i==j) 
		printf ("A%d",i);
	else 
	{
		printf ("(");	
	PRINT_OPTIMAL_PARENS (s,i,s[i][j]); 
	PRINT_OPTIMAL_PARENS (s,s[i][j] + 1, j);
	printf(")"); 
	}
}
int main()
{
	int n,i;
	printf("Enter number of matrices\n");
	scanf("%d",&n);
	n++;
	int arr[n];
	printf("Enter dimensions \n");
	for(i=0;i<n;i++)
	{
		printf("Enter d%d : ",i);
		scanf("%d",&arr[i]);
	}
	int size = sizeof(arr)/sizeof(arr[0]);
	printf("Minimum number of multiplications is %d\n", MatrixChainMultiplication(arr, size));
	printf("sequence of multiplication is ");
	PRINT_OPTIMAL_PARENS(s,1,n-1);
	printf("\n");
	return 0;
	}

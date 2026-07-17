//PRACTICAL-15,Implement knapsack using dp.
//230450131006,Bhagat Mehjabin
#include <stdio.h>

int main() {
	int value[20],wei[20],m,temp1,temp2,i,j,n,C[20][20];

	printf("Enter the capacity: ");
	scanf("%d",&m);

	printf("Enter the number of items: ");
	scanf("%d",&n);

	printf("Enter the values of items:");
	for (i=0;i<n;i++) 
	{
        	scanf("%d",&value[i]);
    	}

	printf("Enter the weights of items:");
    	for (i=0;i<n;i++)
	{
        	scanf("%d",&wei[i]);
    	}

	for (i=0;i<=m;i++)
	{
        	C[0][i]=0;
    	}
    	for (i=0;i<=n;i++) 
	{
        	C[i][0]=0;
    	}

	for (i=1;i<=n;i++) 
	{
		for (j=1;j<=m;j++)
		{
			if (wei[i-1]>j) 
			{
              		C[i][j] = C[i-1][j];
            		} 
			else 
			{
              		temp1 = C[i-1][j];
              		temp2 = value[i-1]+C[i-1][j-wei[i-1]];
              		C[i][j]=(temp1 >= temp2)?temp1:temp2;
            		}
        	}
    	}

	printf("\nDP Table:\n");
	for (i = 0; i <= n; i++) 
    	{
        	for (j = 0; j <= m; j++) 
		{
            		printf("%d ", C[i][j]);
		}
		printf("\n");
    	}

	i = n;
	int k = m;
	int count[20] = {0,0,0};
	while (k > 0 && i > 0)
	{
		if (C[i][k] != C[i - 1][k]) 
		{
		count[i-1]=1;
		k=k-wei[i-1];
		i--;
       	}
       	else
		{
			count[i-1]=0;
			i--;
		}
	}
	printf("item is: ");
	for (i = 0; i < n; i++)
	{
    			printf("%d ",count[i]);
	}
	printf("\nMaximum value: %d", C[n][m]);
	return 0;
}
	



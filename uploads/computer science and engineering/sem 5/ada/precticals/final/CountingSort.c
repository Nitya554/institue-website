#include<stdio.h>
int main()
{
	int A[5],n,i,j,k=5,B[8],C[6]; 
	printf("Enter size of array:");
	scanf("%d",&n);
	printf("Enter elements:");
	for(i=0;i<n;i++)
	{
		scanf("%d",&A[i]);
	}
	for(i=0;i<=k;i++)
	{
		C[i]=0;
	}
	for(j=0;j<8;j++)
	{
		C[A[j]]=C[A[j]]+1;
	}
	for(i=1;i<=k;i++)
	{
		C[i]=C[i]+C[i-1];
	}
	for(j=7;j>=0;j--)
	{
		B[C[A[j]]-1]=A[j];
		C[A[j]]=C[A[j]]-1;
	}
	printf("Sorted Sequence using counting sort:");
	for(i=0;i<8;i++)
	{
		printf("%d",B[i]);
	}
}
